<?php 

global $wpdb;
$table_name = $wpdb->prefix . 'design_crud';

if(isset($_POST['design_crud_submit'])){
     $result = $wpdb->insert($table_name, [
        'name' => sanitize_text_field($_POST['name']),
        'email' => sanitize_email($_POST['email']),
        'address' => sanitize_text_field($_POST['address']),
    ]);
     if($result === false){
        echo "<div class='error'><p>Insert failed: " . $wpdb->last_error . "</p></div>";
    } else {
        echo "<div class='updated'><p>Data Added</p></div>";
    }
}


?>


<div class="design-crud-form-wrapper"><h1>ADD Crud</h1>
<a href="admin.php?page=design_crud">GO LIST CRUD</a>
<form method="post" action="">
     
        <div class="dc-field">
            <label for="dc-name">Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="dc-field">
            <label for="dc-email">Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="dc-field">
            <label for="dc-address">Address</label>
            <textarea id="dc-address" name="address" rows="4" required></textarea>
        </div>

        <div class="dc-field">
            <button type="submit" name="design_crud_submit">
                Save Data
            </button>
        </div>

    </form>
</div>
