<?php
/**
 * Plugin Name: MMHS Admissions
 * Description: Online admissions applications for Mother Mary High School Kagadi. Custom MySQL tables, JOIN query and full CRUD using prepared statements. Use shortcode [mmhs_apply].
 * Version: 1.0.0
 * Author: Student Developer
 * Text Domain: mmhs-admissions
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

global $wpdb;
define( 'MMHS_T_CLASSES', $wpdb->prefix . 'mmhs_classes' );
define( 'MMHS_T_APPS', $wpdb->prefix . 'mmhs_applications' );
define( 'MMHS_T_MSGS', $wpdb->prefix . 'mmhs_messages' );

/* ---------- Install: create tables and seed classes ---------- */
register_activation_hook( __FILE__, 'mmhs_install' );
function mmhs_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset = $wpdb->get_charset_collate();

	dbDelta( "CREATE TABLE " . MMHS_T_CLASSES . " (
		id INT UNSIGNED NOT NULL AUTO_INCREMENT,
		name VARCHAR(100) NOT NULL,
		level VARCHAR(50) NOT NULL DEFAULT '',
		PRIMARY KEY  (id)
	) $charset;" );

	dbDelta( "CREATE TABLE " . MMHS_T_APPS . " (
		id INT UNSIGNED NOT NULL AUTO_INCREMENT,
		class_id INT UNSIGNED NOT NULL,
		student_name VARCHAR(150) NOT NULL,
		parent_name VARCHAR(150) NOT NULL,
		phone VARCHAR(30) NOT NULL,
		email VARCHAR(150) NOT NULL DEFAULT '',
		message TEXT NULL,
		report_files TEXT NULL,
		status VARCHAR(20) NOT NULL DEFAULT 'pending',
		created_at DATETIME NOT NULL,
		PRIMARY KEY  (id),
		KEY class_id (class_id)
	) $charset;" );

	dbDelta( "CREATE TABLE " . MMHS_T_MSGS . " (
		id INT UNSIGNED NOT NULL AUTO_INCREMENT,
		name VARCHAR(150) NOT NULL,
		email VARCHAR(150) NOT NULL,
		phone VARCHAR(30) NOT NULL DEFAULT '',
		subject VARCHAR(200) NOT NULL DEFAULT '',
		message TEXT NOT NULL,
		created_at DATETIME NOT NULL,
		PRIMARY KEY  (id)
	) $charset;" );
	update_option( 'mmhs_db_ver', '4' );

	// Make sure every class exists (adds Senior Six on existing sites without touching other rows).
	$seed = array( array( 'Senior One', 'O-Level' ), array( 'Senior Two', 'O-Level' ), array( 'Senior Three', 'O-Level' ), array( 'Senior Four', 'O-Level' ), array( 'Senior Five', 'A-Level' ), array( 'Senior Six', 'A-Level' ) );
	foreach ( $seed as $s ) {
		$has = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM " . MMHS_T_CLASSES . " WHERE name = %s", $s[0] ) );
		if ( 0 === $has ) {
			$wpdb->insert( MMHS_T_CLASSES, array( 'name' => $s[0], 'level' => $s[1] ), array( '%s', '%s' ) );
		}
	}
}

function mmhs_statuses() { return array( 'pending', 'accepted', 'rejected' ); }

/* ---------- Required report-file uploads (stored privately, downloaded by admins only) ---------- */
/** All website submissions go straight to the official school email (change it only here). */
if ( ! defined( 'MMHS_OFFICIAL_EMAIL' ) ) { define( 'MMHS_OFFICIAL_EMAIL', 'mothermaryhighschool726@gmail.com' ); }
function mmhs_school_email() { return MMHS_OFFICIAL_EMAIL; }
/** Send mail and remember if the server could not send it (shown to the admin). */
function mmhs_send( $to, $subject, $body, $headers = array(), $attachments = array() ) {
	$ok = wp_mail( $to, $subject, $body, $headers, $attachments );
	if ( ! $ok ) { update_option( 'mmhs_mail_failed', current_time( 'mysql' ) ); }
	return $ok;
}
function mmhs_report_max() { return min( 2 * MB_IN_BYTES, wp_max_upload_size() ); }
function mmhs_report_ext() { return array( 'pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx' ); }
function mmhs_report_dir() {
	$u   = wp_upload_dir();
	$dir = trailingslashit( $u['basedir'] ) . 'mmhs-reports';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
		file_put_contents( $dir . '/.htaccess', "Order allow,deny\nDeny from all\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n" );
		file_put_contents( $dir . '/index.php', "<?php // Silence is golden.\n" );
	}
	return $dir;
}
/** Validate + store uploaded files. Returns array of stored files, or false if any file is invalid. No file chosen = empty array (the caller rejects it). */
function mmhs_store_reports() {
	$out = array();
	if ( empty( $_FILES['report_files'] ) || ! is_array( $_FILES['report_files']['name'] ) ) { return $out; }
	$f = $_FILES['report_files'];
	$n = count( $f['name'] );
	$chosen = 0;
	for ( $i = 0; $i < $n; $i++ ) {
		if ( UPLOAD_ERR_NO_FILE === (int) $f['error'][ $i ] ) { continue; }
		$chosen++;
		if ( $chosen > 3 ) { return false; }
		if ( UPLOAD_ERR_OK !== (int) $f['error'][ $i ] || $f['size'][ $i ] > mmhs_report_max() || ! is_uploaded_file( $f['tmp_name'][ $i ] ) ) { return false; }
		$orig = sanitize_file_name( wp_unslash( $f['name'][ $i ] ) );
		$ext  = strtolower( pathinfo( $orig, PATHINFO_EXTENSION ) );
		if ( ! in_array( $ext, mmhs_report_ext(), true ) ) { return false; }
		$chk = wp_check_filetype_and_ext( $f['tmp_name'][ $i ], $orig );
		if ( empty( $chk['ext'] ) || ! in_array( strtolower( $chk['ext'] ), mmhs_report_ext(), true ) ) { return false; }
		$name = bin2hex( random_bytes( 10 ) ) . '.' . $ext;
		if ( ! move_uploaded_file( $f['tmp_name'][ $i ], mmhs_report_dir() . '/' . $name ) ) { return false; }
		$out[] = array( 'f' => $name, 'n' => $orig );
	}
	return $out;
}
function mmhs_report_list( $json ) {
	$a = $json ? json_decode( $json, true ) : array();
	return is_array( $a ) ? $a : array();
}
add_action( 'admin_post_mmhs_report', function () {
	global $wpdb;
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Not allowed.' ); }
	$id = absint( $_GET['id'] ?? 0 ); $i = absint( $_GET['i'] ?? 0 );
	check_admin_referer( 'mmhs_report_' . $id . '_' . $i );
	$files = mmhs_report_list( $wpdb->get_var( $wpdb->prepare( "SELECT report_files FROM " . MMHS_T_APPS . " WHERE id = %d", $id ) ) );
	if ( ! isset( $files[ $i ] ) ) { wp_die( 'File not found.' ); }
	$path = mmhs_report_dir() . '/' . basename( $files[ $i ]['f'] );
	if ( ! is_file( $path ) ) { wp_die( 'File is missing on the server.' ); }
	nocache_headers();
	header( 'Content-Type: application/octet-stream' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $files[ $i ]['n'] ) . '"' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path );
	exit;
} );
function mmhs_report_links( $row_id, $json ) {
	$links = array();
	foreach ( mmhs_report_list( $json ) as $i => $f ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=mmhs_report&id=' . (int) $row_id . '&i=' . (int) $i ), 'mmhs_report_' . (int) $row_id . '_' . (int) $i );
		$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html( $f['n'] ) . '</a>';
	}
	return $links ? implode( '<br>', $links ) : '&mdash;';
}

/* ---------- Public form: shortcode [mmhs_apply] ---------- */
add_shortcode( 'mmhs_apply', 'mmhs_apply_form' );
function mmhs_apply_form() {
	global $wpdb;
	$classes = $wpdb->get_results( "SELECT id, name FROM " . MMHS_T_CLASSES . " ORDER BY id ASC" );
	$notice  = '';
	if ( isset( $_GET['mmhs'] ) ) {
		if ( 'ok' === $_GET['mmhs'] ) {
			$notice = '<div class="mmhs-notice ok">Thank you. Your application was received. The school will contact you.</div>';
		} elseif ( 'file' === $_GET['mmhs'] ) {
			$notice = '<div class="mmhs-notice err">Please attach your previous class report. Use PDF, JPG, PNG, DOC or DOCX, up to 3 files of ' . esc_html( size_format( mmhs_report_max() ) ) . ' each.</div>';
		} else {
			$notice = '<div class="mmhs-notice err">Please fill in all required fields correctly and try again.</div>';
		}
	}
	ob_start();
	echo $notice; // Static markup only.
	?>
	<form class="mmhs-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="mmhs_submit">
		<?php wp_nonce_field( 'mmhs_submit', 'mmhs_nonce' ); ?>
		<input type="text" name="website" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
		<label for="mmhs_student">Student full name *</label>
		<input type="text" id="mmhs_student" name="student_name" required maxlength="150">
		<label for="mmhs_class">Class applying for *</label>
		<select id="mmhs_class" name="class_id" required>
			<option value="">Select class</option>
			<?php foreach ( $classes as $c ) : ?>
				<option value="<?php echo esc_attr( $c->id ); ?>"><?php echo esc_html( $c->name ); ?></option>
			<?php endforeach; ?>
		</select>
		<label for="mmhs_parent">Parent / guardian name *</label>
		<input type="text" id="mmhs_parent" name="parent_name" required maxlength="150">
		<label for="mmhs_phone">Phone *</label>
		<input type="tel" id="mmhs_phone" name="phone" required maxlength="30">
		<label for="mmhs_email">Email</label>
		<input type="email" id="mmhs_email" name="email" maxlength="150">
		<label for="mmhs_reports">Previous class report *</label>
		<input type="file" id="mmhs_reports" name="report_files[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
		<small class="mmhs-hint">Required. Please attach your child's last report card: PDF, JPG, PNG or Word, up to 3 files of <?php echo esc_html( size_format( mmhs_report_max() ) ); ?> each.</small>
		<label for="mmhs_msg">Message</label>
		<textarea id="mmhs_msg" name="message" rows="4"></textarea>
		<p><button type="submit" class="btn btn-red">Submit application</button></p>
	</form>
	<?php
	return ob_get_clean();
}

/* ---------- CREATE (public + admin) ---------- */
add_action( 'admin_post_nopriv_mmhs_submit', 'mmhs_handle_submit' );
add_action( 'admin_post_mmhs_submit', 'mmhs_handle_submit' );
function mmhs_handle_submit() {
	global $wpdb;
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'mmhs', $back );

	if ( ! isset( $_POST['mmhs_nonce'] ) || ! wp_verify_nonce( $_POST['mmhs_nonce'], 'mmhs_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'mmhs', 'err', $back ) ); exit;
	}
	if ( ! empty( $_POST['website'] ) ) { // Honeypot: bots fill this.
		wp_safe_redirect( add_query_arg( 'mmhs', 'ok', $back ) ); exit;
	}

	$class_id = absint( $_POST['class_id'] ?? 0 );
	$student  = sanitize_text_field( wp_unslash( $_POST['student_name'] ?? '' ) );
	$parent   = sanitize_text_field( wp_unslash( $_POST['parent_name'] ?? '' ) );
	$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$message  = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	$class_ok = $class_id ? $wpdb->get_var( $wpdb->prepare( "SELECT id FROM " . MMHS_T_CLASSES . " WHERE id = %d", $class_id ) ) : null;
	if ( ! $class_ok || '' === $student || '' === $parent || '' === $phone ) {
		wp_safe_redirect( add_query_arg( 'mmhs', 'err', $back ) ); exit;
	}

	$files = mmhs_store_reports(); // Optional: empty array when nothing was attached.
	if ( false === $files || ! $files ) { // The report is required: at least one valid file.
		wp_safe_redirect( add_query_arg( 'mmhs', 'file', $back ) ); exit;
	}

	$wpdb->query( $wpdb->prepare(
		"INSERT INTO " . MMHS_T_APPS . " (class_id, student_name, parent_name, phone, email, message, report_files, status, created_at) VALUES (%d, %s, %s, %s, %s, %s, %s, %s, %s)",
		$class_id, $student, $parent, $phone, $email, $message, $files ? wp_json_encode( $files ) : '', 'pending', current_time( 'mysql' )
	) );
	$app_id = (int) $wpdb->insert_id;

	// Email the school with the application and the report files attached.
	$class_name  = (string) $wpdb->get_var( $wpdb->prepare( "SELECT name FROM " . MMHS_T_CLASSES . " WHERE id = %d", $class_id ) );
	$attachments = array();
	foreach ( $files as $f ) { $attachments[] = mmhs_report_dir() . '/' . basename( $f['f'] ); }
	$body = "A new admission application was submitted on the school website.\n\n"
		. "Student: $student\nClass applying for: $class_name\nParent / guardian: $parent\nPhone: $phone\nEmail: " . ( $email ? $email : '(not given)' ) . "\n\nMessage:\n" . ( $message ? $message : '(none)' )
		. "\n\nReport files attached: " . count( $files )
		. "\n\nReview it in the dashboard: " . admin_url( 'admin.php?page=mmhs-admissions&do=edit&id=' . $app_id );
	$headers = array();
	if ( is_email( $email ) ) { $headers[] = 'Reply-To: ' . $parent . ' <' . $email . '>'; }
	mmhs_send( mmhs_school_email(), '[Admission] ' . $student . ' - ' . $class_name, $body, $headers, $attachments );

	// Friendly confirmation to the parent, if they gave an email address.
	if ( is_email( $email ) ) {
		mmhs_send( $email, 'We received the application for ' . $student,
			"Dear $parent,\n\nThank you for applying to Mother Mary High School Kagadi. We have received the application for $student ($class_name). The school will contact you on $phone.\n\nWork and Pray\nMother Mary High School Kagadi" );
	}

	wp_safe_redirect( add_query_arg( 'mmhs', 'ok', $back ) ); exit;
}

/* ---------- Admin menu ---------- */
add_action( 'admin_menu', function () {
	add_menu_page( 'Admissions', 'Admissions', 'manage_options', 'mmhs-admissions', 'mmhs_admin_page', 'dashicons-id', 26 );
} );

/* ---------- UPDATE and DELETE handlers (admin) ---------- */
add_action( 'admin_post_mmhs_save', 'mmhs_admin_save' );
function mmhs_admin_save() {
	global $wpdb;
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Not allowed.' ); }
	check_admin_referer( 'mmhs_save' );

	$id       = absint( $_POST['id'] ?? 0 );
	$class_id = absint( $_POST['class_id'] ?? 0 );
	$student  = sanitize_text_field( wp_unslash( $_POST['student_name'] ?? '' ) );
	$parent   = sanitize_text_field( wp_unslash( $_POST['parent_name'] ?? '' ) );
	$phone    = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$email    = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$message  = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$status   = sanitize_text_field( wp_unslash( $_POST['status'] ?? 'pending' ) );
	if ( ! in_array( $status, mmhs_statuses(), true ) ) { $status = 'pending'; }

	$list = admin_url( 'admin.php?page=mmhs-admissions' );
	if ( ! $class_id || '' === $student || '' === $parent || '' === $phone ) {
		wp_safe_redirect( add_query_arg( 'msg', 'invalid', $list ) ); exit;
	}

	if ( $id ) {
		$wpdb->query( $wpdb->prepare(
			"UPDATE " . MMHS_T_APPS . " SET class_id=%d, student_name=%s, parent_name=%s, phone=%s, email=%s, message=%s, status=%s WHERE id=%d",
			$class_id, $student, $parent, $phone, $email, $message, $status, $id
		) );
		$msg = 'updated';
	} else {
		$wpdb->query( $wpdb->prepare(
			"INSERT INTO " . MMHS_T_APPS . " (class_id, student_name, parent_name, phone, email, message, status, created_at) VALUES (%d, %s, %s, %s, %s, %s, %s, %s)",
			$class_id, $student, $parent, $phone, $email, $message, $status, current_time( 'mysql' )
		) );
		$msg = 'created';
	}
	wp_safe_redirect( add_query_arg( 'msg', $msg, $list ) ); exit;
}

add_action( 'admin_post_mmhs_delete', 'mmhs_admin_delete' );
function mmhs_admin_delete() {
	global $wpdb;
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Not allowed.' ); }
	$id = absint( $_GET['id'] ?? 0 );
	check_admin_referer( 'mmhs_delete_' . $id );
	foreach ( mmhs_report_list( $wpdb->get_var( $wpdb->prepare( "SELECT report_files FROM " . MMHS_T_APPS . " WHERE id = %d", $id ) ) ) as $f ) {
		$p = mmhs_report_dir() . '/' . basename( $f['f'] );
		if ( is_file( $p ) ) { unlink( $p ); }
	}
	$wpdb->query( $wpdb->prepare( "DELETE FROM " . MMHS_T_APPS . " WHERE id = %d", $id ) );
	wp_safe_redirect( add_query_arg( 'msg', 'deleted', admin_url( 'admin.php?page=mmhs-admissions' ) ) ); exit;
}

/* ---------- READ: admin list (JOIN) and edit form ---------- */
function mmhs_admin_page() {
	global $wpdb;
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$action = sanitize_key( $_GET['do'] ?? 'list' );
	echo '<div class="wrap"><h1 class="wp-heading-inline">Admissions</h1> ';
	echo '<a class="page-title-action" href="' . esc_url( admin_url( 'admin.php?page=mmhs-admissions&do=edit' ) ) . '">Add application</a><hr class="wp-header-end">';

	if ( get_option( 'mmhs_mail_failed' ) ) {
		echo '<div class="notice notice-warning"><p><strong>Email notice:</strong> the server could not send an email on ' . esc_html( get_option( 'mmhs_mail_failed' ) ) . '. Applications are still saved here. On a local WampServer this is normal; on live hosting, install the WP Mail SMTP plugin so emails reach ' . esc_html( MMHS_OFFICIAL_EMAIL ) . '.</p></div>';
	}
	$msgs = array( 'created' => 'Application added.', 'updated' => 'Application updated.', 'deleted' => 'Application deleted.', 'invalid' => 'Please fill in all required fields.' );
	$m = sanitize_key( $_GET['msg'] ?? '' );
	if ( isset( $msgs[ $m ] ) ) {
		echo '<div class="notice notice-' . ( 'invalid' === $m ? 'error' : 'success' ) . ' is-dismissible"><p>' . esc_html( $msgs[ $m ] ) . '</p></div>';
	}

	if ( 'edit' === $action ) {
		$id  = absint( $_GET['id'] ?? 0 );
		$row = $id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM " . MMHS_T_APPS . " WHERE id = %d", $id ) ) : null;
		$classes = $wpdb->get_results( "SELECT id, name FROM " . MMHS_T_CLASSES . " ORDER BY id" );
		$v = function ( $f ) use ( $row ) { return $row ? $row->$f : ''; };
		?>
		<h2><?php echo $row ? 'Edit application' : 'New application'; ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mmhs_save">
			<input type="hidden" name="id" value="<?php echo esc_attr( $id ); ?>">
			<?php wp_nonce_field( 'mmhs_save' ); ?>
			<table class="form-table">
				<tr><th>Student name *</th><td><input class="regular-text" name="student_name" value="<?php echo esc_attr( $v( 'student_name' ) ); ?>" required></td></tr>
				<tr><th>Class *</th><td><select name="class_id" required>
					<?php foreach ( $classes as $c ) : ?>
						<option value="<?php echo esc_attr( $c->id ); ?>" <?php selected( (int) $v( 'class_id' ), (int) $c->id ); ?>><?php echo esc_html( $c->name ); ?></option>
					<?php endforeach; ?></select></td></tr>
				<tr><th>Parent name *</th><td><input class="regular-text" name="parent_name" value="<?php echo esc_attr( $v( 'parent_name' ) ); ?>" required></td></tr>
				<tr><th>Phone *</th><td><input class="regular-text" name="phone" value="<?php echo esc_attr( $v( 'phone' ) ); ?>" required></td></tr>
				<tr><th>Email</th><td><input type="email" class="regular-text" name="email" value="<?php echo esc_attr( $v( 'email' ) ); ?>"></td></tr>
				<tr><th>Message</th><td><textarea class="large-text" rows="4" name="message"><?php echo esc_textarea( $v( 'message' ) ); ?></textarea></td></tr>
				<?php if ( $row ) : ?><tr><th>Report files</th><td><?php echo mmhs_report_links( $id, $row->report_files ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td></tr><?php endif; ?>
				<tr><th>Status</th><td><select name="status">
					<?php foreach ( mmhs_statuses() as $s ) : ?>
						<option value="<?php echo esc_attr( $s ); ?>" <?php selected( $v( 'status' ) ?: 'pending', $s ); ?>><?php echo esc_html( ucfirst( $s ) ); ?></option>
					<?php endforeach; ?></select></td></tr>
			</table>
			<?php submit_button( $row ? 'Update' : 'Save' ); ?>
		</form>
		</div>
		<?php
		return;
	}

	// JOIN: applications with their class name.
	$rows = $wpdb->get_results(
		"SELECT a.id, a.student_name, a.parent_name, a.phone, a.email, a.status, a.created_at, a.report_files, c.name AS class_name
		 FROM " . MMHS_T_APPS . " a
		 INNER JOIN " . MMHS_T_CLASSES . " c ON c.id = a.class_id
		 ORDER BY a.created_at DESC"
	);
	?>
	<table class="wp-list-table widefat striped">
		<thead><tr><th>Date</th><th>Student</th><th>Class</th><th>Parent</th><th>Phone</th><th>Email</th><th>Report</th><th>Status</th><th>Actions</th></tr></thead>
		<tbody>
		<?php if ( ! $rows ) : ?>
			<tr><td colspan="9">No applications yet.</td></tr>
		<?php else : foreach ( $rows as $r ) :
			$edit = admin_url( 'admin.php?page=mmhs-admissions&do=edit&id=' . (int) $r->id );
			$del  = wp_nonce_url( admin_url( 'admin-post.php?action=mmhs_delete&id=' . (int) $r->id ), 'mmhs_delete_' . (int) $r->id ); ?>
			<tr>
				<td><?php echo esc_html( $r->created_at ); ?></td>
				<td><?php echo esc_html( $r->student_name ); ?></td>
				<td><?php echo esc_html( $r->class_name ); ?></td>
				<td><?php echo esc_html( $r->parent_name ); ?></td>
				<td><?php echo esc_html( $r->phone ); ?></td>
				<td><?php echo esc_html( $r->email ); ?></td>
				<td><?php echo mmhs_report_links( $r->id, $r->report_files ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
				<td><?php echo esc_html( ucfirst( $r->status ) ); ?></td>
				<td><a href="<?php echo esc_url( $edit ); ?>">Edit</a> | <a href="<?php echo esc_url( $del ); ?>" onclick="return confirm('Delete this application?');">Delete</a></td>
			</tr>
		<?php endforeach; endif; ?>
		</tbody>
	</table>
	</div>
	<?php
}


/* ---------- Existing installs: create the messages table without re-activating ---------- */
add_action( 'plugins_loaded', function () {
	if ( '4' !== get_option( 'mmhs_db_ver' ) ) { mmhs_install(); }
} );

/* =====================================================================
 * Contact form: [mmhs_contact_form]  (messages saved in MySQL + emailed)
 * ===================================================================== */
add_shortcode( 'mmhs_contact_form', 'mmhs_contact_form' );
function mmhs_contact_form() {
	$m      = isset( $_GET['mmhs_msg'] ) ? sanitize_key( $_GET['mmhs_msg'] ) : '';
	$notice = '';
	if ( 'sent' === $m ) {
		$notice = '<div class="mmhs-notice ok">Thank you. Your message was received and the school will reply soon.</div>';
	} elseif ( 'err' === $m ) {
		$notice = '<div class="mmhs-notice err">Please fill in your name, a valid email and a message (at least 10 characters), then try again.</div>';
	}
	ob_start();
	echo $notice; // Static markup only.
	?>
	<form class="mmhs-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="mmhs_contact">
		<?php wp_nonce_field( 'mmhs_contact', 'mmhs_cnonce' ); ?>
		<input type="text" name="website" value="" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">
		<div class="form-row">
			<div><label for="mmhs_c_name">Your name *</label>
			<input type="text" id="mmhs_c_name" name="c_name" required maxlength="150"></div>
			<div><label for="mmhs_c_email">Your email *</label>
			<input type="email" id="mmhs_c_email" name="c_email" required maxlength="150"></div>
		</div>
		<div class="form-row">
			<div><label for="mmhs_c_phone">Phone</label>
			<input type="tel" id="mmhs_c_phone" name="c_phone" maxlength="30"></div>
			<div><label for="mmhs_c_subject">Subject</label>
			<input type="text" id="mmhs_c_subject" name="c_subject" maxlength="200"></div>
		</div>
		<label for="mmhs_c_msg">Message *</label>
		<textarea id="mmhs_c_msg" name="c_message" rows="5" required minlength="10"></textarea>
		<p><button type="submit" class="btn btn-red">Send message</button></p>
	</form>
	<?php
	return ob_get_clean();
}

add_action( 'admin_post_nopriv_mmhs_contact', 'mmhs_contact_submit' );
add_action( 'admin_post_mmhs_contact', 'mmhs_contact_submit' );
function mmhs_contact_submit() {
	global $wpdb;
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'mmhs_msg', $back );
	$go   = function ( $r ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'mmhs_msg', $r, $back ) . '#contact-form' );
		exit;
	};

	if ( ! isset( $_POST['mmhs_cnonce'] ) || ! wp_verify_nonce( $_POST['mmhs_cnonce'], 'mmhs_contact' ) ) { $go( 'err' ); }
	if ( ! empty( $_POST['website'] ) ) { $go( 'sent' ); } // Honeypot.

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'mmhs_c_' . md5( $ip );
	if ( get_transient( $key ) ) { $go( 'err' ); } // One message per 30 seconds per visitor.

	$name    = sanitize_text_field( wp_unslash( $_POST['c_name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['c_email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['c_phone'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['c_subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['c_message'] ?? '' ) );

	if ( '' === $name || ! is_email( $email ) || strlen( $message ) < 10 ) { $go( 'err' ); }
	set_transient( $key, 1, 30 );

	$wpdb->query( $wpdb->prepare(
		"INSERT INTO " . MMHS_T_MSGS . " (name, email, phone, subject, message, created_at) VALUES (%s, %s, %s, %s, %s, %s)",
		$name, $email, $phone, $subject, $message, current_time( 'mysql' )
	) );

	// Email the school too. On a local server without mail this simply returns false; the message is still saved.
	$to = mmhs_school_email();
	$body = "Name: $name\nEmail: $email\nPhone: $phone\n\n$message";
	mmhs_send( $to, '[Website] ' . ( $subject ? $subject : 'New contact message' ), $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	$go( 'sent' );
}

/* ---------- Admin: Messages screen (read + delete) ---------- */
add_action( 'admin_menu', function () {
	add_submenu_page( 'mmhs-admissions', 'Contact messages', 'Messages', 'manage_options', 'mmhs-messages', 'mmhs_messages_page' );
}, 20 );

add_action( 'admin_post_mmhs_msg_delete', function () {
	global $wpdb;
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Not allowed.' ); }
	$id = absint( $_GET['id'] ?? 0 );
	check_admin_referer( 'mmhs_msg_delete_' . $id );
	$wpdb->query( $wpdb->prepare( "DELETE FROM " . MMHS_T_MSGS . " WHERE id = %d", $id ) );
	wp_safe_redirect( add_query_arg( 'msg', 'deleted', admin_url( 'admin.php?page=mmhs-messages' ) ) );
	exit;
} );

function mmhs_messages_page() {
	global $wpdb;
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$rows = $wpdb->get_results( "SELECT * FROM " . MMHS_T_MSGS . " ORDER BY created_at DESC" );
	echo '<div class="wrap"><h1>Contact messages</h1>';
	if ( 'deleted' === sanitize_key( $_GET['msg'] ?? '' ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>Message deleted.</p></div>';
	}
	?>
	<table class="wp-list-table widefat striped">
		<thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Action</th></tr></thead>
		<tbody>
		<?php if ( ! $rows ) : ?>
			<tr><td colspan="7">No messages yet.</td></tr>
		<?php else : foreach ( $rows as $r ) :
			$del = wp_nonce_url( admin_url( 'admin-post.php?action=mmhs_msg_delete&id=' . (int) $r->id ), 'mmhs_msg_delete_' . (int) $r->id ); ?>
			<tr>
				<td><?php echo esc_html( $r->created_at ); ?></td>
				<td><?php echo esc_html( $r->name ); ?></td>
				<td><a href="mailto:<?php echo esc_attr( $r->email ); ?>"><?php echo esc_html( $r->email ); ?></a></td>
				<td><?php echo esc_html( $r->phone ); ?></td>
				<td><?php echo esc_html( $r->subject ); ?></td>
				<td><?php echo nl2br( esc_html( $r->message ) ); ?></td>
				<td><a href="<?php echo esc_url( $del ); ?>" onclick="return confirm('Delete this message?');">Delete</a></td>
			</tr>
		<?php endforeach; endif; ?>
		</tbody>
	</table></div>
	<?php
}
