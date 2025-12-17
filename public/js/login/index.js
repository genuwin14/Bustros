document.getElementById("adminBreadcrumb").addEventListener("click", function () {
    showAdminForm();
});

document.getElementById("customerBreadcrumb").addEventListener("click", function () {
    showCustomerForm();
});

document.getElementById("applicantsBreadcrumb").addEventListener("click", function () {
    showApplicantsForm();
});

function showAdminForm() {
    document.getElementById("adminLogin").classList.remove("d-none");
    document.getElementById("customerLogin").classList.add("d-none");
    document.getElementById("applicantsLogin").classList.add("d-none");

    document.getElementById("adminBreadcrumb").classList.add("active");
    document.getElementById("customerBreadcrumb").classList.remove("active");
    document.getElementById("applicantsBreadcrumb").classList.remove("active");

    document.getElementById("additionalLinks").style.display = "none";
}

function showCustomerForm() {
    document.getElementById("adminLogin").classList.add("d-none");
    document.getElementById("customerLogin").classList.remove("d-none");
    document.getElementById("applicantsLogin").classList.add("d-none");

    document.getElementById("customerBreadcrumb").classList.add("active");
    document.getElementById("adminBreadcrumb").classList.remove("active");
    document.getElementById("applicantsBreadcrumb").classList.remove("active");

    document.getElementById("additionalLinks").style.display = "block";
}

function showApplicantsForm() {
    document.getElementById("adminLogin").classList.add("d-none");
    document.getElementById("customerLogin").classList.add("d-none");
    document.getElementById("applicantsLogin").classList.remove("d-none");

    document.getElementById("applicantsBreadcrumb").classList.add("active");
    document.getElementById("adminBreadcrumb").classList.remove("active");
    document.getElementById("customerBreadcrumb").classList.remove("active");

    document.getElementById("additionalLinks").style.display = "none";
}

document.addEventListener("DOMContentLoaded", function() {
    showCustomerForm();
});

document.getElementById("applicantsLogin").addEventListener("submit", function(event) {
    const resumeInput = document.getElementById("applicant_resume");
    const maxFileSize = 25 * 1024 * 1024;

    if (resumeInput.files.length > 0) {
        const fileSize = resumeInput.files[0].size;

        if (fileSize > maxFileSize) {
            alert("Resume file size should not exceed 25MB.");
            event.preventDefault();
        }
    }
});