<h3 class="page-title">Welcome to Barangay Management System</h3>
<p class="page-kicker">Quick overview of current barangay records and requests.</p>
<div class="col-12">
    <div class="row gx-3 dashboard-grid row-cols-1 row-cols-sm-2 row-cols-xl-4">
        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="w-100 d-flex align-items-center">
                        <div class="col-auto pe-3">
                            <span class="stat-icon"><span class="fa fa-th-list fs-4 text-success"></span></span>
                        </div>
                        <div class="col-auto flex-grow-1">
                            <div class="stat-label">Households</div>
                            <div class="stat-value">
                                <?php 
                                $household = $conn->query("SELECT count(household_id) as `count` FROM `household_list` ")->fetchArray()['count'];
                                echo $household > 0 ? number_format($household) : 0 ;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="w-100 d-flex align-items-center">
                        <div class="col-auto pe-3">
                            <span class="stat-icon"><span class="fa fa-user fs-4 text-primary"></span></span>
                        </div>
                        <div class="col-auto flex-grow-1">
                            <div class="stat-label">Individual Clearance</div>
                            <div class="stat-value">
                                <?php 
                                $clearance = $conn->query("SELECT count(RequestID) as `count` FROM `request` ")->fetchArray()['count'];
                                echo $clearance > 0 ? number_format($clearance) : 0 ;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="w-100 d-flex align-items-center">
                        <div class="col-auto pe-3">
                            <span class="stat-icon"><span class="fa fa-file-alt fs-4 text-warning"></span></span>
                        </div>
                        <div class="col-auto flex-grow-1">
                            <div class="stat-label">Business Permits</div>
                            <div class="stat-value">
                                <?php 
                                $business_clearance = $conn->query("SELECT count(business_clearance_id) as `count` FROM `business_clearance_list` ")->fetchArray()['count'];
                                echo $business_clearance > 0 ? number_format($business_clearance) : 0 ;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="w-100 d-flex align-items-center">
                        <div class="col-auto pe-3">
                            <span class="stat-icon"><span class="fa fa-list fs-4 text-primary"></span></span>
                        </div>
                        <div class="col-auto flex-grow-1">
                            <div class="stat-label">Complaints</div>
                            <div class="stat-value">
                                <?php 
                                $complaint = $conn->query("SELECT count(complaint_id) as `count` FROM `complaint_list`")->fetchArray()['count'];
                                echo $complaint > 0 ? number_format($complaint) : 0 ;
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(function(){
        $('.restock').click(function(){
            uni_modal('Add New Stock for <span class="text-primary">'+$(this).attr('data-name')+"</span>","manage_stock.php?pid="+$(this).attr('data-pid'))
        })
        $('table#inventory').dataTable()
    })
</script>
