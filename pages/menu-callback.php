


<?php


global $wpdb;
$table_name = $wpdb->prefix . 'design_crud';


//delete
if(isset($_GET['delete'])){
    $wpdb->delete($table_name, [
        'id'=> intval($_GET['delete'])
    ]);
}

$row = $wpdb->get_results(
    "SELECT * FROM $table_name"
);

?>


<div class="design-crud-form-wrapper">
    <h1> <a href="admin.php?page=design_crud_add">CRUD ADD</a> </h1>

    <table class="design-crud-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $id = 1;
         foreach($row as $value): ?>
           
            <tr>
                <td><?php echo $id++ ?></td>
                <td><?php echo $value->name ?></td>
                <td><?php echo $value->email ?></td>
                <td><?php echo $value->address ?></td>
                <td>
                    <a href="admin.php?page=design_crud_edit&id=<?php echo $value->id?>" class="dc-edit">Edit</a>
                    |
                    <a href="admin.php?page=design_crud&delete=<?php echo $value->id?>" class="dc-delete">Delete</a>
                </td>
            </tr>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>
