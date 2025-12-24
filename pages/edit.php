



<?php 

global $wpdb;
$table_name = $wpdb->prefix . 'design_crud';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$row = $wpdb->get_row(
     $wpdb->prepare("SELECT * FROM $table_name WHERE id=%d", $id)
);
if(isset($_POST['Update'])){
     $result = $wpdb->update(
          $table_name, array(
               'name' => sanitize_text_field($_POST['name']),
               'email' => sanitize_email($_POST['email']),
               'address' => sanitize_text_field($_POST['address']),
          ), array(
               'id'=> $id
          )
     );

     if($result === false){
     // Query failed
     echo "<div class='error'><p>Update Failed</p></div>";
     } elseif($result === 0){
     // Query succeeded কিন্তু data same → কোন row change হয়নি
     echo "<div class='updated'><p>No changes made</p></div>";
     } else {
     // Update successful → row updated হয়েছে
     echo "<div class='updated'><p>Update Successfully</p></div>";
     }
}



?>

<div class="design-crud-form-wrapper"><h1>ADD Crud</h1>
<form method="post" action="">
     
        <div class="dc-field">
            <label for="dc-name">Name</label>
            <input type="text" name="name" value="<?php echo esc_attr($row->name); ?>" required>

        </div>

        <div class="dc-field">
            <label for="dc-email">Email</label>
            <input type="email" name="email" value="<?php echo esc_attr($row->email); ?>" required>

        </div>

        <div class="dc-field">
            <label for="dc-address">Address</label>
            <textarea id="dc-address" name="address" rows="4" required><?php echo esc_textarea($row->address); ?></textarea>

        </div>

        <div class="dc-field">
            <button type="submit" name="Update">
                Save Data
            </button>
        </div>

    </form>
</div>