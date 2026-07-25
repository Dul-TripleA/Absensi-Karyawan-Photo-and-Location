import $ from "jquery";
window.$ = window.jQuery = $;

import DataTable from "datatables.net";

$(document).ready(function () {
    $("#employeeTable").DataTable({
        processing: true,
        serverSide: true,
        ajax: "/employees/data",
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex" },
            { data: "name", name: "name" },
            { data: "email", name: "email" },
            { data: "position", name: "position" },
            { data: "action", name: "action" },
        ],
    });
});

import SignaturePad from "signature_pad";
window.SignaturePad = SignaturePad;
