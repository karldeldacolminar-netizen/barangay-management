<?php
require_once("./../DBConnection.php");
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT r.*, a.FirstName, a.LastName, a.Address, a.ContactNumber, a.BirthDate FROM `request` r INNER JOIN `applicant` a ON r.ApplicantID = a.ApplicantID where r.RequestID = '{$_GET['id']}'");
    foreach($qry->fetchArray() as $k => $v){
        $$k = $v;
    }
}
$officials = $conn->query("SELECT * FROM barangay_official ORDER BY Position ASC");
$types = $conn->query("SELECT * FROM clearance_type ORDER BY TypeName ASC");
?>
<div class="container-fluid">
    <form action="" id="clearance-form">
        <input type="hidden" name="id" value="<?php echo isset($RequestID) ? $RequestID : '' ?>">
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
        <div class="form-group">
            <label for="Purpose" class="control-label">Purpose</label>
            <textarea rows="2" name="Purpose" id="Purpose" class="form-control form-control-sm rounded-0" required style="resize:none"><?php echo isset($Purpose) ? $Purpose : '' ?></textarea>
        </div>
        <div class="form-group">
            <label for="Status" class="control-label">Status</label>
            <select name="Status" id="Status" class="form-control form-control-sm rounded-0" required>
                <option value="Pending" <?php echo isset($Status) && $Status == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Approved" <?php echo isset($Status) && $Status == 'Approved' ? 'selected' : '' ?>>Approved</option>
                <option value="Rejected" <?php echo isset($Status) && $Status == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </div>
        <div class="form-group">
            <label for="OfficialID" class="control-label">Barangay Official</label>
            <select name="OfficialID" id="OfficialID" class="form-control form-control-sm rounded-0" required>
                <option value="">Select Official</option>
                <?php while($row = $officials->fetchArray()): ?>
                <option value="<?php echo $row['OfficialID'] ?>" <?php echo isset($OfficialID) && $OfficialID == $row['OfficialID'] ? 'selected' : '' ?>><?php echo $row['Position'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="TypeID" class="control-label">Clearance Type</label>
            <select name="TypeID" id="TypeID" class="form-control form-control-sm rounded-0" required>
                <option value="">Select Type</option>
                <?php while($row = $types->fetchArray()): ?>
                <option value="<?php echo $row['TypeID'] ?>" <?php echo isset($TypeID) && $TypeID == $row['TypeID'] ? 'selected' : '' ?>><?php echo $row['TypeName'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#clearance-form').submit(function(e){
            e.preventDefault();
            $('.pop_msg').remove()
            var _this = $(this)
            var _el = $('<div>')
                _el.addClass('pop_msg')
            $('#uni_modal button').attr('disabled',true)
            $('#uni_modal button[type="submit"]').text('submitting form...')
            $.ajax({
                url:'./../Actions.php?a=save_clearance',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                dataType: 'json',
                error:err=>{
                    console.log(err)
                    _el.addClass('alert alert-danger')
                    _el.text("An error occurred.")
                    _this.prepend(_el)
                    _el.show('slow')
                     $('#uni_modal button').attr('disabled',false)
                     $('#uni_modal button[type="submit"]').text('Save')
                },
                success:function(resp){
                    if(resp.status == 'success'){
                        location.reload()
                    }else{
                        _el.addClass('alert alert-danger')
                        _el.text(resp.msg)
                        _el.hide()
                        _this.prepend(_el)
                        _el.show('slow')
                    }
                     $('#uni_modal button').attr('disabled',false)
                     $('#uni_modal button[type="submit"]').text('Save')
                }
            })
        })
    })
</script>