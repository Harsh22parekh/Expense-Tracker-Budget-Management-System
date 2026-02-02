// js/expense.js
function toggleTeam() {
    if ($('#expense-type').val() === 'team') {
        $('#team-select').show();
    } else {
        $('#team-select').hide();
    }
}

// page load
$(document).ready(function () {
    toggleTeam();
    $('#expense-type').on('change', toggleTeam);
});
