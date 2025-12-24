jQuery(document).ready(function($){
    $('.dc-delete').on('click', function(){
        return confirm('Are you sure you want to delete this record?');
    });
});