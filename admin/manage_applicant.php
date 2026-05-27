<?php
require_once("./../DBConnection.php");
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM `applicant` where ApplicantID = '{$_GET['id']}'");
    foreach($qry->fetchArray() as $k => $v){
        $$k = $v;
    }
}
?>
<div class="container-fluid">
    <form action="" id="applicant-form">
        <input type="hidden" name="id" value="<?php echo isset($ApplicantID) ? $ApplicantID : '' ?>">
        <div class="form-group row">
            <div class="col-md-6">
                <label for="LastName" class="control-label">Last Name</label>
                <input type="text" name="LastName" id="LastName" class="form-control form-control-sm rounded-0" value="<?php echo isset($LastName) ? $LastName : '' ?>" required>
            </div>
            <div class="col-md-6">
                <label for="FirstName" class="control-label">First Name</label>
                <input type="text" name="FirstName" id="FirstName" class="form-control form-control-sm rounded-0" value="<?php echo isset($FirstName) ? $FirstName : '' ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label for="Address" class="control-label">Address</label>
            <input type="text" name="Address" id="Address" class="form-control form-control-sm rounded-0" value="<?php echo isset($Address) ? $Address : '' ?>" required>
        </div>
        <div class="form-group">
            <label for="ContactNumber" class="control-label">Contact Number</label>
            <input type="text" pattern="[0-9]+" name="ContactNumber" id="ContactNumber" class="form-control form-control-sm rounded-0" value="<?php echo isset($ContactNumber) ? $ContactNumber : '' ?>" required>
        </div>
        <div class="form-group">
            <label for="BirthDate" class="control-label">Birth Date</label>
            <input type="date" name="BirthDate" id="BirthDate" class="form-control form-control-sm rounded-0" value="<?php echo isset($BirthDate) ? $BirthDate : '' ?>" required>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#applicant-form').submit(function(e){
            e.preventDefault();
            $('.pop_msg').remove()
            var _this = $(this)
            var _el = $('<div>')
                _el.addClass('pop_msg')
            $('.card-footer button').attr('disabled',true)
            $.ajax({
                url:'./../Actions.php?a=save_applicant',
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