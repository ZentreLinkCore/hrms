<style scoped>
.dropzone {
    border: 2px dashed #007bff;
    padding: 20px;
    text-align: center;
    color: #6c757d;
}

.dz-message {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px; /* Adds space between the icon and the text */
    font-size: 16px;
    font-weight: bold;
}

.dz-message i {
    font-size: 1.5rem; /* You can adjust this value */
}
</style>

<template>
    <div class="page-content">
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Uploader</a></li>
                <li class="breadcrumb-item active" aria-current="page">File Uploader</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">File Uploader</h6>
                            <div>
                                <button class="btn btn-link p-0" type="button" aria-haspopup="true" aria-expanded="false" title="Download">
                                    <i class="icon-lg text-muted pb-3px mdi mdi-download"></i>
                                </button>
                            </div>
                        </div>
                        <form class="forms-sample">
                            <div class="mb-3">
                                <label for="exampleFormControlSelect1" class="form-label">Excel Template</label>
                                <select class="form-select" id="exampleFormControlSelect1">
                                    <option selected disabled>Select Template</option>
                                    <option>Employee</option>
                                    <option>Position</option>
                                    <option>Job Level</option>
                                    <option>Classification</option>
                                    <option>Leaves</option>
                                    <option>Wage Increase</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <div id="myDropzone" class="dropzone">
                                    <div class="dz-message">
                                        <i class="mdi mdi-cloud-upload-outline"></i>
                                        Drop files here or click to upload.
                                    </div>
                                    <button id="cancelButton" type="button" class="btn btn-danger mt-2" style="display: none;">Cancel Upload</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-3">Error Logs</p>
                        <div class="table-responsive" style="height: 200px !important;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Row</th>
                                        <th style="text-align: center;">Error</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-primary">
                                        <td>Row 1</td>
                                        <td>Duplicate Effectivity Date</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="dt-row">
            <div class="col-lg-12 stretch-card">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-3">
                            Preview
                        </p>
                        <div class="table-responsive pt-3 mb-3" style="height: 320px;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">EmpID</th>
                                        <th style="text-align: center;">Employee Name</th>
                                        <th style="text-align: center;">Salary Increase</th>
                                        <th style="text-align: center;">Effectivity Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-primary">
                                        <td>00001</td>
                                        <td>Bruno Nash</td>
                                        <td>90000</td>
                                        <td>January 01, 2016</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="btn btn-danger me-2"><i class="mdi mdi-refresh"></i> Reset</button>
                        <button type="submit" class="btn btn-success me-2"><i class="mdi mdi-upload-circle-outline"></i> Insert</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted } from "vue";
import Dropzone from "dropzone";
import "dropzone/dist/dropzone.css";

onMounted(() => {
    const dropzone = new Dropzone("#myDropzone", {
        url: "/file-upload",
        paramName: "file",
        maxFiles: 1,
        maxFilesize: 2,
        acceptedFiles: ".xlsx",
        init() {
            console.log("Dropzone initialized");

            // When a file is added, show the cancel button
            this.on("addedfile", function(file) {
                document.getElementById("cancelButton").style.display = "inline-block";  // Show cancel button
            });

            // When a file is removed, hide the cancel button
            this.on("removedfile", function() {
                document.getElementById("cancelButton").style.display = "none";  // Hide cancel button
            });

            // Cancel the file upload when the cancel button is clicked
            document.getElementById("cancelButton").addEventListener("click", function() {
                dropzone.removeAllFiles(true);  // Removes all files and cancels any ongoing uploads
                document.getElementById("cancelButton").style.display = "none";  // Hide cancel button after cancellation
            });
        },
    });
});
</script>