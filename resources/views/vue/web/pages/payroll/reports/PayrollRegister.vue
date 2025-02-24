<style scoped>
.avatar-md {
    height: 5rem;
    width: 5rem;
}

.img-thumbnail {
    padding: 0.25rem;
    background-color: #f1f3f7;
    border: 1px solid #eff0f2;
    border-radius: 0.75rem;
}

.avatar-title {
    align-items: center;
    background-color: #3b76e1;
    color: #fff;
    display: flex;
    font-weight: 500;
    height: 100%;
    justify-content: center;
    width: 100%;
}

.active-dot {
  color: green;
}

.inactive-dot {
  color: grey;
}

.resign-dot {
  color: red;
}
</style>

<template>
    <div class="page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Payroll's Access</a></li>
                <li class="breadcrumb-item"><a href="#">Payroll Reports</a></li>
                <li class="breadcrumb-item active" aria-current="page">Payroll Register</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Payroll Register</h6>
                            <div class="dropdown">
                                <button class="btn btn-link p-0" type="button" id="dropdownMenuButton3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-dots-horizontal"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton3">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="printTable"><span class="mdi mdi-printer-outline"></span> &nbsp; Print</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportTable"><span class="mdi mdi-export-variant"></span> &nbsp; Export to Excel</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" @click="exportToPDF"><span class="mdi mdi-file-pdf-box"></span> &nbsp; Export to PDF</a>
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;" data-bs-toggle="modal" data-bs-target="#varyingModal" data-bs-whatever="@getbootstrap">
                                        <span class="mdi mdi-magnify"></span> &nbsp; Search
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="varyingModal" tabindex="-1" aria-labelledby="varyingModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="varyingModalLabel">Search : Payroll Register</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                                </div>
                                <div class="modal-body">
                                    <form>
                                    <div class="mb-3">
                                        <label for="employee-name" class="form-label">Employee Name:</label>
                                        <input type="search" class="form-control" id="employee-name">
                                    </div>
                                    <div class="mb-3">
                                        <label for="position" class="form-label">Position</label>
                                        <input type="search" class="form-control" id="position">
                                    </div>
                                    <div class="mb-3">
                                        <label for="classification" class="form-label">Classification</label>
                                        <input type="search" class="form-control" id="classification">
                                    </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary btn-icon-text btn-danger" data-bs-dismiss="modal">
                                        <i class="btn-icon-prepend" data-feather="x-circle"></i>
                                        Close
                                    </button>
                                    <button type="button" class="btn btn-primary btn-icon-text btn-success">
                                        <i class="btn-icon-prepend" data-feather="search"></i>
                                        Search
                                    </button>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="d-flex align-items-center">
                                <select v-model="entriesPerPage" @change="updateEntries" class="form-select form-select-sm">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="30">30</option>
                                    <option value="50">50</option>
                                    <option value="all">All</option>
                                </select>
                                <label class="ms-2">entries</label>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="printTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>EmpID</th>
                                        <th>Employee Name</th>
                                        <th>Department</th>
                                        <th>Section</th>
                                        <th style="color: royalblue;">Salary</th>
                                        <th style="color: royalblue;">Daily Rate</th>
                                        <th style="color: royalblue;">Whrs</th>
                                        <th style="color: royalblue;">Whrs Amount</th>
                                        <th style="color: royalblue;">Late</th>
                                        <th style="color: royalblue;">Late Amount</th>
                                        <th style="color: royalblue;">Undertime</th>
                                        <th style="color: royalblue;">Undertime Amount</th>
                                        <th style="color: royalblue;">Absent</th>
                                        <th style="color: royalblue;">Absent Amount</th>
                                        <th style="color: #ad00ff;">SL<br>(Days)</th>
                                        <th style="color: #ad00ff;">SL Amount</th>
                                        <th style="color: #ad00ff;">VL<br>(Days)</th>
                                        <th style="color: #ad00ff;">VL Amount</th>
                                        <th style="color: #ad00ff;">BDL<br>(Days)</th>
                                        <th style="color: #ad00ff;">BDL Amount</th>
                                        <th style="color: #ad00ff;">CL<br>(Days)</th>
                                        <th style="color: #ad00ff;">CL Amount</th>
                                        <th style="color: #ad00ff;">ML<br>(Days)</th>
                                        <th style="color: #ad00ff;">ML Amount</th>
                                        <th style="color: #ad00ff;">SPL<br>(Days)</th>
                                        <th style="color: #ad00ff;">SPL Amount</th>
                                        <th style="color: #ad00ff;">LWOP<br>(Days)</th>
                                        <th style="color: #ad00ff;">LWOP Amount</th>
                                        <th style="color: #ad00ff;">OBT</th>
                                        <th style="color: #ad00ff;">OBT Amount</th>
                                        <th style="color: #096e35;">Reg. OT</th>
                                        <th style="color: #096e35;">Reg. OT Amount</th>
                                        <th style="color: #096e35;">RD Hrs</th>
                                        <th style="color: #096e35;">RD Amount</th>
                                        <th style="color: #096e35;">RDOT Hrs</th>
                                        <th style="color: #096e35;">RDOT Amount</th>
                                        <th style="color: #938b4f;">SH Hrs</th>
                                        <th style="color: #938b4f;">SH Amount</th>
                                        <th style="color: #938b4f;">SH RD Hrs</th>
                                        <th style="color: #938b4f;">SH RD Amount</th>
                                        <th style="color: #938b4f;">LH Hrs</th>
                                        <th style="color: #938b4f;">LH Amount</th>
                                        <th style="color: #938b4f;">LH RD Hrs</th>
                                        <th style="color: #938b4f;">LH RD Amount</th>
                                        <th style="color: #ad5eb5;">SH OT Hrs</th>
                                        <th style="color: #ad5eb5;">SH OT Amount</th>
                                        <th style="color: #ad5eb5;">SH RD OT Hrs</th>
                                        <th style="color: #ad5eb5;">SH RD OT Amount</th>
                                        <th style="color: #ad5eb5;">LH OT Hrs</th>
                                        <th style="color: #ad5eb5;">LH OT Amount</th>
                                        <th style="color: #ad5eb5;">LH RD OT Hrs</th>
                                        <th style="color: #ad5eb5;">LH RD OT Amount</th>
                                        <th style="color: #14a000;">NP Reg.</th>
                                        <th style="color: #14a000;">NP Reg. Amount</th>
                                        <th style="color: #14a000;">NP RD Hrs</th>
                                        <th style="color: #14a000;">NP RD Amount</th>
                                        <th style="color: #14a000;">NP SH Hrs</th>
                                        <th style="color: #14a000;">NP SH Amount</th>
                                        <th style="color: #14a000;">NP SH RD Hrs</th>
                                        <th style="color: #14a000;">NP SH RD Amount</th>
                                        <th style="color: #14a000;">NP LH Hrs</th>
                                        <th style="color: #14a000;">NP LH Amount</th>
                                        <th style="color: #14a000;">NP LH RD Hrs</th>
                                        <th style="color: #14a000;">NP LH RD Amount</th>
                                        <th style="color: #a72daf;">NPOT Hrs</th>
                                        <th style="color: #a72daf;">NPOT Amount</th>
                                        <th style="color: #a72daf;">NPOT RD Hrs</th>
                                        <th style="color: #a72daf;">NPOT RD Amount</th>
                                        <th style="color: #a72daf;">NPOT SH Hrs</th>
                                        <th style="color: #a72daf;">NPOT SH amount</th>
                                        <th style="color: #a72daf;">NPOT SH RD Hrs</th>
                                        <th style="color: #a72daf;">NPOT SH RD Amount</th>
                                        <th style="color: #a72daf;">NPOT LH Hrs</th>
                                        <th style="color: #a72daf;">NPOT LH Amount</th>
                                        <th style="color: #a72daf;">NPOT LH RD Hrs</th>
                                        <th style="color: #a72daf;">NPOT LH RD Amount</th>
                                        <th style="color: #0076ff;">Service Charge</th>
                                        <th style="color: #0076ff;">Incentives</th>
                                        <th style="color: #0076ff;">Adjustment</th>
                                        <th style="color: #887777;">Total Gross</th>
                                        <th style="color: #cc0c20;">SSS EE Share</th>
                                        <th style="color: #cc0c20;">SSS WISP EE Share</th>
                                        <th style="color: #cc0c20;">HDMF EE Share</th>
                                        <th style="color: #cc0c20;">PHIC EE Share</th>
                                        <th style="color: #cc0c20;">Withholding Tax</th>
                                        <th style="color: #bf5418;">HDMF Loans</th>
                                        <th style="color: #bf5418;">SSS Salary Loan</th>
                                        <th style="color: #05a34a;">Net Pay</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>0001</td>
                                        <td>Test, Admin D.</td>
                                        <td>IT</td>
                                        <td>Software</td>
                                        <td style="color: royalblue">20000</td>
                                        <td style="color: royalblue">800</td> 
                                        <td style="color: royalblue">104</td> 
                                        <td style="color: royalblue">10000</td>
                                        <td style="color: royalblue">0.80</td>
                                        <td style="color: royalblue">35.80</td>
                                        <td style="color: royalblue">2.00</td>
                                        <td style="color: royalblue">200.00</td>
                                        <td style="color: royalblue">1.00</td>
                                        <td style="color: royalblue">104</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #0076ff;">7890.78</td>
                                        <td style="color: #0076ff;">4546.99</td>
                                        <td style="color: #0076ff;">786.00</td>
                                        <td style="color: #887777">987789.00</td>
                                        <td style="color: #cc0c20;">950.00</td>
                                        <td style="color: #cc0c20;">450.00</td>
                                        <td style="color: #cc0c20;">200.00</td>
                                        <td style="color: #cc0c20;">678.00</td>
                                        <td style="color: #cc0c20;">70098.00</td>
                                        <td style="color: #bf5418">890.00</td>
                                        <td style="color: #bf5418">678.00</td>
                                        <td style="color: #05a34a;">67798.00</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>0001</td>
                                        <td>Test, Admin D.</td>
                                        <td>IT</td>
                                        <td>Software</td>
                                        <td style="color: royalblue">20000</td>
                                        <td style="color: royalblue">800</td> 
                                        <td style="color: royalblue">104</td> 
                                        <td style="color: royalblue">10000</td>
                                        <td style="color: royalblue">0.80</td>
                                        <td style="color: royalblue">35.80</td>
                                        <td style="color: royalblue">2.00</td>
                                        <td style="color: royalblue">200.00</td>
                                        <td style="color: royalblue">1.00</td>
                                        <td style="color: royalblue">104</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #0076ff;">7890.78</td>
                                        <td style="color: #0076ff;">4546.99</td>
                                        <td style="color: #0076ff;">786.00</td>
                                        <td style="color: #887777">987789.00</td>
                                        <td style="color: #cc0c20;">950.00</td>
                                        <td style="color: #cc0c20;">450.00</td>
                                        <td style="color: #cc0c20;">200.00</td>
                                        <td style="color: #cc0c20;">678.00</td>
                                        <td style="color: #cc0c20;">70098.00</td>
                                        <td style="color: #bf5418">890.00</td>
                                        <td style="color: #bf5418">678.00</td>
                                        <td style="color: #05a34a;">67798.00</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>0001</td>
                                        <td>Test, Admin D.</td>
                                        <td>IT</td>
                                        <td>Software</td>
                                        <td style="color: royalblue">20000</td>
                                        <td style="color: royalblue">800</td> 
                                        <td style="color: royalblue">104</td> 
                                        <td style="color: royalblue">10000</td>
                                        <td style="color: royalblue">0.80</td>
                                        <td style="color: royalblue">35.80</td>
                                        <td style="color: royalblue">2.00</td>
                                        <td style="color: royalblue">200.00</td>
                                        <td style="color: royalblue">1.00</td>
                                        <td style="color: royalblue">104</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #0076ff;">7890.78</td>
                                        <td style="color: #0076ff;">4546.99</td>
                                        <td style="color: #0076ff;">786.00</td>
                                        <td style="color: #887777">987789.00</td>
                                        <td style="color: #cc0c20;">950.00</td>
                                        <td style="color: #cc0c20;">450.00</td>
                                        <td style="color: #cc0c20;">200.00</td>
                                        <td style="color: #cc0c20;">678.00</td>
                                        <td style="color: #cc0c20;">70098.00</td>
                                        <td style="color: #bf5418">890.00</td>
                                        <td style="color: #bf5418">678.00</td>
                                        <td style="color: #05a34a;">67798.00</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>0001</td>
                                        <td>Test, Admin D.</td>
                                        <td>IT</td>
                                        <td>Software</td>
                                        <td style="color: royalblue">20000</td>
                                        <td style="color: royalblue">800</td> 
                                        <td style="color: royalblue">104</td> 
                                        <td style="color: royalblue">10000</td>
                                        <td style="color: royalblue">0.80</td>
                                        <td style="color: royalblue">35.80</td>
                                        <td style="color: royalblue">2.00</td>
                                        <td style="color: royalblue">200.00</td>
                                        <td style="color: royalblue">1.00</td>
                                        <td style="color: royalblue">104</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #0076ff;">7890.78</td>
                                        <td style="color: #0076ff;">4546.99</td>
                                        <td style="color: #0076ff;">786.00</td>
                                        <td style="color: #887777">987789.00</td>
                                        <td style="color: #cc0c20;">950.00</td>
                                        <td style="color: #cc0c20;">450.00</td>
                                        <td style="color: #cc0c20;">200.00</td>
                                        <td style="color: #cc0c20;">678.00</td>
                                        <td style="color: #cc0c20;">70098.00</td>
                                        <td style="color: #bf5418">890.00</td>
                                        <td style="color: #bf5418">678.00</td>
                                        <td style="color: #05a34a;">67798.00</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>0001</td>
                                        <td>Test, Admin D.</td>
                                        <td>IT</td>
                                        <td>Software</td>
                                        <td style="color: royalblue">20000</td>
                                        <td style="color: royalblue">800</td> 
                                        <td style="color: royalblue">104</td> 
                                        <td style="color: royalblue">10000</td>
                                        <td style="color: royalblue">0.80</td>
                                        <td style="color: royalblue">35.80</td>
                                        <td style="color: royalblue">2.00</td>
                                        <td style="color: royalblue">200.00</td>
                                        <td style="color: royalblue">1.00</td>
                                        <td style="color: royalblue">104</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #0076ff;">7890.78</td>
                                        <td style="color: #0076ff;">4546.99</td>
                                        <td style="color: #0076ff;">786.00</td>
                                        <td style="color: #887777">987789.00</td>
                                        <td style="color: #cc0c20;">950.00</td>
                                        <td style="color: #cc0c20;">450.00</td>
                                        <td style="color: #cc0c20;">200.00</td>
                                        <td style="color: #cc0c20;">678.00</td>
                                        <td style="color: #cc0c20;">70098.00</td>
                                        <td style="color: #bf5418">890.00</td>
                                        <td style="color: #bf5418">678.00</td>
                                        <td style="color: #05a34a;">67798.00</td>
                                    </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>0001</td>
                                        <td>Test, Admin D.</td>
                                        <td>IT</td>
                                        <td>Software</td>
                                        <td style="color: royalblue">20000</td>
                                        <td style="color: royalblue">800</td> 
                                        <td style="color: royalblue">104</td> 
                                        <td style="color: royalblue">10000</td>
                                        <td style="color: royalblue">0.80</td>
                                        <td style="color: royalblue">35.80</td>
                                        <td style="color: royalblue">2.00</td>
                                        <td style="color: royalblue">200.00</td>
                                        <td style="color: royalblue">1.00</td>
                                        <td style="color: royalblue">104</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #ad00ff;">1.00</td>
                                        <td style="color: #ad00ff;">800.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #096e35;">4.00</td>
                                        <td style="color: #096e35;">590.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #938b4f;">1.00</td>
                                        <td style="color: #938b4f;">300.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #ad5eb5;">2.00</td>
                                        <td style="color: #ad5eb5;">340.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #14a000">2.00</td>
                                        <td style="color: #14a000">140.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #a72daf;">3.00</td>
                                        <td style="color: #a72daf;">456.00</td>
                                        <td style="color: #0076ff;">7890.78</td>
                                        <td style="color: #0076ff;">4546.99</td>
                                        <td style="color: #0076ff;">786.00</td>
                                        <td style="color: #887777">987789.00</td>
                                        <td style="color: #cc0c20;">950.00</td>
                                        <td style="color: #cc0c20;">450.00</td>
                                        <td style="color: #cc0c20;">200.00</td>
                                        <td style="color: #cc0c20;">678.00</td>
                                        <td style="color: #cc0c20;">70098.00</td>
                                        <td style="color: #bf5418">890.00</td>
                                        <td style="color: #bf5418">678.00</td>
                                        <td style="color: #05a34a;">67798.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-0 align-items-center pb-4">
            <div class="col-sm-6">
                <div><p class="mb-sm-0">Showing 1 to 10 of 57 entries</p></div>
            </div>
            <div class="col-sm-6">
                <div class="float-sm-end">
                    <ul class="pagination mb-sm-0">
                        <li class="page-item disabled">
                            <a href="#" class="page-link"><i class="mdi mdi-chevron-left"></i></a>
                        </li>
                        <li class="page-item active"><a href="#" class="page-link">1</a></li>
                        <li class="page-item"><a href="#" class="page-link">2</a></li>
                        <li class="page-item"><a href="#" class="page-link">3</a></li>
                        <li class="page-item"><a href="#" class="page-link">4</a></li>
                        <li class="page-item"><a href="#" class="page-link">5</a></li>
                        <li class="page-item">
                            <a href="#" class="page-link"><i class="mdi mdi-chevron-right"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import * as XLSX from "xlsx";
import jsPDF from "jspdf";  // Import jsPDF
import html2canvas from "html2canvas";  // Import html2canvas to capture HTML

const entriesPerPage = ref('10');

const printTable = () => {
    window.print();
};

const exportTable = () => {
    const table = document.getElementById("printTable");

    if (table) {
        const workbook = XLSX.utils.table_to_book(table, { sheet: "My Team Attendance" });
        
        XLSX.writeFile(workbook, "myteamattendance.xlsx");
    } else {
        console.error("Table element not found!");
    }
};

const exportToPDF = () => {
    const table = document.getElementById("printTable");

    // Capture the table as an image using html2canvas
    html2canvas(table).then(canvas => {
        const imgData = canvas.toDataURL("image/png");

        const pdf = new jsPDF('p', 'pt', 'a4');
        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();

        // Calculate dimensions to fit the image within PDF page
        const imgWidth = pageWidth;
        const imgHeight = (canvas.height * pageWidth) / canvas.width;

        pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
        pdf.save("myteamattendance.pdf");
    });
};
</script>