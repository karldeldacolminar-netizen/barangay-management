<?php
require_once("./../DBConnection.php");
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM `clearance_type` where TypeID = '{$_GET['id']}'");
    foreach($qry->fetchArray() as $k => $v){
        $$k = $v;
    }
}
?>
<div class="container-fluid">
    <form action="" id="type-form">
        <input type="hidden" name="id" value="<?php echo isset($TypeID) ? $TypeID : '' ?>">
        <div class="form-group">
            <label for="TypeName" class="control-label">Type Name</label>
            <input type="text" name="TypeName" id="TypeName" class="form-control form-control-sm rounded-0" value="<?php echo isset($TypeName) ? $TypeName : '' ?>" required>
        </div>
        <div class="form-group">
            <label for="Description" class="control-label">Description</label>
            <textarea rows="3" name="Description" id="Description" class="form-control form-control-sm rounded-0" placeholder="(optional)"><?php echo isset($Description) ? $Description : '' ?></textarea>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#type-form').submit(function(e){
            e.preventDefault();
            $('.pop_msg').remove()
            var _this = $(this)
            var _el = $('<div>')
                _el.addClass('pop_msg')
            $('.card-footer button').attr('disabled',true)
            $.ajax({
                url:'./../Actions.php?a=save_clearance_type',
                method:'POST',
                data:$(this).serialize(),
                dataType:'JSON',
                error:err=>{
                    console.log(err)
                    _el.addClass('alert alert-danger')
                    _el.text("An error occurred.")
                    _this.prepend(_el)
                    _el.show('slow')
                    $('.card-footer button').attr('disabled',false)
                },
                success:function(resp){
                    if(resp.status == 'success'){
                        _el.addClass('alert alert-success')
                        _el.text(resp.msg)
                        _this.prepend(_el)
                        $('.card-footer button').attr('disabled',false)
                        setTimeout(() => {
                            location.reload()
                        }, 2000);
                    }else{
                        _el.addClass('alert alert-danger')
                        _el.text(resp.msg)
                        _this.prepend(_el)
                        _el.show('slow')
                        $('.card-footer button').attr('disabled',false)
                    }
                }
            })
        })
    })
</script>