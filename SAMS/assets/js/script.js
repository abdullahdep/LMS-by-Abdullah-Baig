document.querySelectorAll("input[name='assign_to_all']").forEach(function (allCheckbox) {
    allCheckbox.addEventListener('change', function () {
        if (allCheckbox.checked) {
            document.querySelectorAll("input[name='student_ids[]']").forEach(function (studentCheckbox) {
                studentCheckbox.checked = false;
            });
        }
    });
});

document.querySelectorAll("input[name='student_ids[]']").forEach(function (studentCheckbox) {
    studentCheckbox.addEventListener('change', function () {
        if (studentCheckbox.checked) {
            const allCheckbox = document.querySelector("input[name='assign_to_all']");
            if (allCheckbox) allCheckbox.checked = false;
        }
    });
});

document.querySelectorAll('[data-confirm]').forEach(function (element) {
    element.addEventListener('click', function (event) {
        if (!confirm(element.dataset.confirm)) event.preventDefault();
    });
});
