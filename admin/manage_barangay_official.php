<?php
require_once("./../DBConnection.php");
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM `barangay_official` where OfficialID = '{$_GET['id']}'");
    foreach($qry->fetchArray() as $k => $v){
        $$k = $v;
    }
}
?>
<div class="container-fluid">
    <form action="" id="official-form">
        <input type="hidden" name="id" value="<?php echo isset($OfficialID) ? $OfficialID : '' ?>">
        <div class="form-group">
            <label for="Position" class="control-label">Position</label>
            <input type="text" name="Position" id="Position" class="form-control form-control-sm rounded-0" value="<?php echo isset($Position) ? $Position : '' ?>" required>
        </div>
        <div class="form-group">
            <label for="Signature" class="control-label">Signature</label>
            <input type="text" name="Signature" id="Signature" class="form-control form-control-sm rounded-0" value="<?php echo isset($Signature) ? $Signature : '' ?>" placeholder="(optional)">
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#official-form').submit(function(e){
            e.preventDefault();
            $('.pop_msg').remove()
            var _this = $(this)
            var _el = $('<div>')
                _el.addClass('pop_msg')
            $('.card-footer button').attr('disabled',true)
            $.ajax({
                url:'./../Actions.php?a=save_barangay_official',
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