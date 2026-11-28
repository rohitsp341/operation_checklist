<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.meta');
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/gh/priyashpatil/phone-input-by-country@0.0.1/cpi.css" rel="stylesheet"
        crossorigin="anonymous" referrerpolicy="no-referrer">


    <style>
        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }


        .upload-file-button1 {
            color: white;
            text-align: center;
            margin-top: -9px;
            margin-left: 5px;
            width: 108px;
            font-size: 14px;

        }


        input[name='employee_photo'] {
            color: transparent;
        }

        .upload-file-button,
        .upload-file-button:focus {
            border: none !important;
            padding: 7px;
            width: 104px;
            margin-left: 4px;
            /* margin-right: 86px; */
            /* margin-top: -5px; */
        }


        .card-title span {


            font-size: 18px;
            font-weight: 500;
            color: #303773;
            font-family: "Poppins", sans-serif;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }

        #upload_name {
            margin-top: -8px;
        }

        .hide_btn {
            display: none;
        }

        span.select2-selection.select2-selection--multiple {
            height: 58px !important;
        }


        .hidden {
            display: none !important;
        }


        #resign_left_style {
            margin-left: 172px;
        }



        .modal-xl {
            max-width: 90% !important;
        }

        .error {
            color: red;
            font-size: 12px;
            font-weight: 600;
            /* margin-top: 45px; */
        }

        .dataTables_length,
        .dataTables_filter {
            display: block;
        }

        .filter {
            width: 51px;
        }

        tfoot {
            display: table-header-group !important;
        }

        .info {
            margin-bottom: 0rem !important;
            color: brown;
            font-size: 13px;
        }

        #display_resignation_attached_file {
            margin-left: 65px;
            border: 1px solid black;

        }

        #display_resignation_attached_file span {
            font-size: 17px;

        }

        #resign_file_attach_error {
            margin-left: 177px;
        }

        #display_resignation_attached_file img {
            width: 300px;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;

        }

        #display_resignation_attached_file img {
            width: 100%;
            height: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .info1 {
            color: brown;
            font-size: 16px;
            font-weight: bold;
        }

        .toggler {
            position: absolute;
            right: 29px;
            top: 45%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        #toggler {
            position: absolute;
            right: 29px;
            top: 25%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        #upload_name {
            margin-top: -8px;
        }

        #edit_error_1 {
            color: red;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        #btn_excel,
        #btn_excel2,
        #btn_excel3,
        #btn_excel_left,
        #btn_excel2_left,
        #left_remark_btn_excel3,
        #btn_excel3_left_staff_data,
        #btn_excel4 {
            float: right;
            background-color: white;
            color: #303773;
            display: block;
            padding-right: 40px;
            padding-top: 4px;

        }

        .form-select:disabled {
            background-color: #f9f9f9;
        }

        @media only screen and (min-width: 200px) and (max-width: 767px) {
            .tbl-adjust {
                width: 150%;
            }

            ul.chosen-choices {
                height: 57px !important;
                width: 250px !important;
            }

            ul.chosen-results {
                height: 75px !important;
                width: 250px !important;
                overflow-y: scroll;
            }

            #resign_left_style {
                margin-left: 0px;
            }

            #display_resignation_attached_file {
                height: 250px;
                margin-left: 0px;
            }

            #resign_file_attach_error {
                margin-left: 0px;
            }

        }


        .image-design {
            border: 1px solid;
            background: #fff;
            width: 100%;
            height: auto;
            padding: 1%;
        }

        .custom-maroon-btn {
            background-color: #303773;
            border-color: #303773;
        }


        .ui-datepicker {
            width: 265px;
            height: 48px !important;
            color: #303773;
            margin: 5px auto 0;
            font: 12pt Arial, sans-serif;
        }



        .ui-datepicker table {
            background: white;
        }


        .ui-datepicker {
            width: 265px;
            height: 265px;
            color: #303773;
            margin: 5px auto 0;
            font: 12pt Arial, sans-serif;
        }

        .ui-datepicker-header {
            background: #303773;
            color: #303773;
            font-family: 'Times New Roman';
            border-width: 1px 0 0 0;
            border-style: solid;
            border-color: #111;
        }

        .ui-datepicker-calendar .ui-state-default {
            background: linear-gradient(#303773, #303773);
            color: #ffffff;
            height: 35px;
            width: 35px;
            border: 1px;
            border-radius: 2px;
        }

        .ui-datepicker-calendar .ui-state-hover {
            background: white;
            color: #303773;
        }



        #profile_images img {

            width: 100%;
            height: 100%;
            /* object-fit: contain; */
            position: absolute;
            top: 0;
            left: 0;
        }




        .nav-link {
            color: #111;
        }

        .nav-link:hover {
            color: #303773;
        }

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            border-color: #303773;
            color: #303773;

        }

        #profile_images {

            border: 3px solid gold !important;
            border-radius: 10%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
            width: 200px;
            height: 180px;
        }


        textarea {
            height: 163px !important
        }

        #profile_images_2 {
            border: 3px solid gold !important;
            border-radius: 10%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
            width: 178px;
            height: 143px;
            margin-left: 65px;

        }


        #profile_images_2 img {

            width: 100%;
            height: 100%;
            /* object-fit: contain; */
            position: absolute;
            top: 0;
            left: 0;
        }

        .buttons-center {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-content: center;
            justify-content: space-evenly;
            align-items: center;
            column-gap: 2px;
        }

        .buttons-center2 {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-content: center;
            justify-content: space-evenly;
            align-items: center;
            column-gap: 2px;

        }


        /* load page */

        #pageloader {
            background: rgb(255 255 255 / 20%);
            display: none;
            height: 100%;
            position: fixed;
            width: 100%;
            z-index: 9999;
        }

        #pageloader img {
            left: 60%;
            margin-left: -90px;
            margin-top: -32px;
            position: absolute;
            top: 40%;
            height: 150px;
            border: black;
            border-style: double;
            background-color: antiquewhite;
            border-radius: 20px;
        }

        @media screen and (max-width: 600px) {
            #pageloader img {
                left: 50%;
                margin-left: -90px;
                margin-top: -32px;
                position: absolute;
                top: 50%;
                height: 150px;
                border: black;
                border-style: double;
                background-color: antiquewhite;
                border-radius: 20px;
            }


        }

        #image_preview {
            width: 150px;
            height: 140px;
            /* border-radius: 50%; */
            border: 1px solid black;
            overflow: hidden;
            position: relative;
        }

        #image_preview img {
            width: 100%;
            height: 100%;
            /* object-fit: contain; */
            position: absolute;
            top: 0;
            left: 0;
        }


        #preview_table td {
            position: relative;
            /* Makes the td element the reference point for positioning */
            vertical-align: top;
        }

        #preview_table .required-symbol {
            position: absolute;
            top: 58%;
            transform: translateY(-50%);
            right: 41px;
            color: red;
            font-size: 18px;
        }



        #preview_table .required-symbol2 {

            position: absolute;
            /* top: 53%; */
            top: 48px;
            transform: translateY(-50%);
            right: 41px;
            color: red;
            font-size: 18px;
        }


        #preview_table .required-symbol4 {
            position: absolute;
            top: 48px;
            transform: translateY(-50%);
            right: 41px;
            color: red;
            font-size: 18px;
        }


        #preview_table .required-symbol5 {
            position: absolute;
            top: 46px;
            transform: translateY(-50%);
            right: 41px;
            color: red;
            font-size: 18px;
        }



        #upload_bank_details {
            font-size: 12px;
        }

        .country_code {
            position: relative;
        }

        .country_code .form-select {

            width: 200px;


        }

        .country_code .form-select {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1000;

            height: calc(100% - 2px);
            margin: 0;
            border-radius: .25rem 0 0 .25rem;
            border-right-color: transparent;
        }

        #country_code_text {
            padding-left: 30px;
        }


        .country_code {
            height: 50px;
        }

        input[name='employee_photo'] {
            color: transparent;
        }


        input[name='employee_photo']::before {
            font-size: 14px;
            /* content: 'Choose File'; */
            color: #000000;
            font-weight: bold;

        }

        .empty-border-bottom {
            border-bottom: 1px solid #963131;
            /* Adjust border width and color as needed */
        }

        /* 
        #upload_bank_details {
            width: 300px;
            height: 100px;

            border: 1px solid black;
            overflow: hidden;
            margin: 10px;

        } */




        .upload-file-button_resign,
        .upload-file-button_resign:focus {
            border: none !important;
            padding: 7px;
            width: 104px;
            margin-left: 4px;
            /* margin-right: 86px; */
            /* margin-top: -5px; */
        }

        .upload-file-button_resign::file-selector-button {
            background-color: #303773;
            color: #303773;
            border: none;
            padding: 9px;
            /* margin-right: 86px; */
            margin-top: -5px;

        }


        .upload-file-button,
        .upload-file-button:focus {
            border: none !important;
            padding: 3px;
        }

        .upload-file-button::file-selector-button {
            background-color: #303773;
            color: white;
            border: none;
            padding: 9px;


        }

        #num .country_code {
            position: relative;
        }

        #num .country_code .form-select {

            width: 200px;


        }

        #num .country_code .form-select {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1000;
            width: auto;
            height: calc(100% - 2px);
            margin: 0;
            border-radius: .25rem 0 0 .25rem;
            border-right-color: transparent;
        }

        #country_code_text {
            padding-left: 30px;
        }



        #num .country_code {
            height: 40px !important;
        }

        #l1_separate {
            background-color: #eee4e4;
        }

        #l2_separate {
            background-color: #c8eb81;
        }

        #custom-table th,
        #custom-table td {
            border: 1px solid #000000;
        }

        .colored_data {
            font-size: 18px;
            font-weight: 600;
            color: #BA434D;
        }

        .required_field {
            color: red;
            font-size: 18px;

        }

        .card-title {
            padding: 8px 0 7px 0;
            font-size: 18px;
            font-weight: 500;
            color: #303773;
            font-family: "Poppins", sans-serif;
        }

        .form-control:disabled,
        .form-control[readonly] {
            background-color: #f8f9f9;
            opacity: 1;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #f8f9f9;
            border: 1px solid #aaa;
            border-radius: 4px;
            display: inline-block;
            margin-left: 5px;
            margin-top: 5px;
            padding: 0;
        }

        .old_data {
            background-color: #ffdea1;

        }

        .new_data {
            background-color: #ddddea
        }

        /* #ExtralargeModal {
            z-index: 1040;
        }

        #modal2 {
            z-index: 1050;
        }

        #remark_employee_salary_data {
            z-index: 1050;
        }




        .modal-backdrop.show {
            z-index: 1039;
        } */


        #openEmpPhoto {
            width: 78px;
            height: 78px;
            border-radius: 5px;
        }

        #openEmpPhoto img {
            width: 78px;
            height: 78px;
            border-radius: 5px;

        }

        #LeftopenEmpPhoto {
            width: 78px;
            height: 78px;
            border-radius: 5px;
        }

        #LeftopenEmpPhoto img {
            width: 78px;
            height: 78px;
            border-radius: 5px;

        }


        #noteHistoryFiles {
            width: 300px;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #noteHistoryFiles img {
            width: 300px;
            height: 300px;
            border: 3px solid goldenrod;

        }


        #noteHistoryFiles_left {
            width: 300px;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #noteHistoryFiles_left img {
            width: 300px;
            height: 300px;
            border: 3px solid goldenrod;

        }




        .emp_photos_model {
            width: 300px;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;

        }

        .emp_photos_model img {
            width: 300px;
            height: 300px;
            border: 3px solid goldenrod;

        }

        .Left_emp_photos_model {
            width: 300px;
            height: 300px;
            display: flex;
            justify-content: center;
            align-items: center;

        }

        .Left_emp_photos_model img {
            width: 300px;
            height: 300px;
            border: 3px solid goldenrod;

        }



        /* #employee_master_data .dt-center:nth-child(8) {
            width: 10% !important;
            white-space: nowrap;
        }

        #view_salary_data .dt-center:nth-child(2),
        #view_salary_data .dt-center:nth-child(11) {
            width: 15% !important;
            white-space: nowrap;
        }

      

        #employee_separation_data .dt-center:nth-child(9) {
            width: 10% !important;
            white-space: nowrap;
        } */




        /* #view_salary_data .dt-center:nth-child(2) {
            width: 10% !important;
            white-space: nowrap;
        } */

        #model_emp_details,
        #model_emp_details_2,
        #model_emp_details_1,
        #model_emp_details_3,
        #model_emp_details_note_file,
        #history_left_model,
        #recent_tabs_model_emp_details_1,
        #model_emp_details_previous_history {

            top: 86px;
        }

        p {
            margin-top: 0;
            margin-bottom: 0.4rem;
        }

        .no-break {
            white-space: nowrap;
            /* Prevent text from wrapping */
            text-align: center;
        }


        #incremented_value {

            color: red;
        }

        .form-control:disabled,
        .form-control[readonly] {
            background-color: #ffffff;
            opacity: 1;
        }

        #left_modelhistoryfiles,
        #active_modelhistoryfiles {
            top: 80px;
        }




        @media (min-width: 200px) and (max-width: 900px) {


            #profile_images {
                left: 20px;
            }

            .nav-tabs {
                display: flex;
                flex-direction: column;

            }

            #profile_images_2 {
                margin-left: 16px !important;
            }


            #preview_table td {
                position: relative;
                vertical-align: top;
                white-space: nowrap;
            }

            #edit_emp_table {
                overflow-x: auto;

            }


            /* .text-center {
                text-align: center !important;
                display: flex;
                flex-direction: column;
                gap: 10px;
            } */
        }

        .hide_tab {
            display: none !important;
            opacity: 0;
        }

        .fas.fa-file-excel {
            display: none;
            padding: 2px;
        }
    </style>




</head>

<body>

    <div class="col-lg-12" id="pageloader">
        <img src="images/256x256.gif">

    </div>

    @include('layouts.head');
    @include('layouts.sidebar');
    <main id="main" class="main">
        {{-- <div id="infinity_loader"><img src="{{ asset('assets/img/lod.gif') }}"></div> --}}

        <section class="section dashboard">


            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Employee Master </h5>

                    <br>

                    <ul class="nav nav-tabs" id="borderedTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" onclick="load_active_staff();" id="home-tab_active_staff"
                                data-bs-toggle="tab" data-bs-target="#bordered-home1_active_staff" type="button"
                                role="tab" aria-controls="home" aria-selected="true">Active Staff <span id="count_active_staff"></span></button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="left_staff" onclick="load_left_staff();" data-bs-toggle="tab"
                                data-bs-target="#bordered-left_staff" type="button" role="tab" aria-controls="contact"
                                aria-selected="false">Left Staff <span id="count_left_staff"></span></button>
                        </li>


                        <li class="nav-item" role="presentation">
                            <button class="nav-link" onclick="load_on_notice_data();" id="home-tab_on_notice"
                                data-bs-toggle="tab" data-bs-target="#bordered-home_on_notice_tab" type="button"
                                role="tab" aria-controls="home" aria-selected="false">On Notice <span id="count_on_notive_staff"></span></button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="home-tab_long_leave" onclick="load_long_leave_data();" data-bs-toggle="tab"
                                data-bs-target="#bordered-long_leave_tab" type="button" role="tab" aria-controls="contact"
                                aria-selected="false">Long Leave <span id="count_long_leave_staff"></span></button>
                        </li>


                        {{-- <li class="nav-item" role="presentation">
                            <button class="nav-link" id="home-tab_other_status_emp" onclick="load_others_status_emp();" data-bs-toggle="tab"
                                data-bs-target="#bordered-other_status_emp" type="button" role="tab" aria-controls="contact"
                                aria-selected="false">Others <span id="count_others_staff"></span></button>
                        </li> --}}


                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="home-tab_all_employees" onclick="load_all_employees();" data-bs-toggle="tab"
                                data-bs-target="#bordered-all_employees" type="button" role="tab" aria-controls="contact"
                                aria-selected="false">All Employees </button>
                        </li>



                    </ul>


                    <div class="tab-content pt-2" id="borderedTabContent">
                        <div class="tab-pane fade show active" id="bordered-home1_active_staff" role="tabpanel"
                            aria-labelledby="home-tab_active_staff">
                            <div class="col-lg-12" id="tcp_table1" style="overflow-x:auto;">
                                <!-- <div class="col-lg-12"> -->
                                <div class="card">
                                    <div class="card-body" style="overflow-x:auto;">
                                        <table id="employee_master_data" class='display dataTable' style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Emp ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile Number</th>
                                                    <th scope="col">Dept</th>
                                                    <th scope="col">Division</th>
                                                    <th scope="col">Location</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col"> DOJ</th>
                                                    <th scope="col" class="text-center"> Action </th>
                                                </tr>

                                            </thead>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane" id="bordered-left_staff" role="tabpanel" aria-labelledby="left_staff">
                            <div class="col-lg-12" id="tcp_table1">
                                <!-- <div class="col-lg-12"> -->
                                <div class="card">
                                    <div class="card-body" style="overflow-x: auto;">
                                        <table id="employee_separation_data" class='display dataTable'
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Emp ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile Number</th>
                                                    <th scope="col">Dept</th>
                                                    <th scope="col">Division</th>
                                                    <th scope="col">Location</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col">Separation Mode</th>
                                                    <th scope="col"> DOJ</th>
                                                    <th scopr="col" class="text-center"> Action </th>
                                                </tr>

                                            </thead>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="tab-pane" id="bordered-left_staff" role="tabpanel" aria-labelledby="left_staff">
                            <div class="col-lg-12" id="tcp_table1">
                                <!-- <div class="col-lg-12"> -->
                                <div class="card">
                                    <div class="card-body" style="overflow-x: auto;">
                                        <table id="employee_separation_data" class='display dataTable'
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Emp ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile Number</th>
                                                    <th scope="col">Dept</th>
                                                    <th scope="col">Division</th>
                                                    <th scope="col">Location</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col">Separation Mode</th>
                                                    <th scope="col"> DOJ</th>
                                                    <th scopr="col" class="text-center"> Action </th>
                                                </tr>

                                            </thead>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="tab-pane" id="bordered-home_on_notice_tab" role="tabpanel" aria-labelledby="home-tab_on_notice">
                            <div class="col-lg-12" id="tcp_table1">
                                <!-- <div class="col-lg-12"> -->
                                <div class="card">
                                    <div class="card-body" style="overflow-x: auto;">
                                        <table id="employee_on_notice_data" class='display dataTable'
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Emp ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile Number</th>
                                                    <th scope="col">Dept</th>
                                                    <th scope="col">Division</th>
                                                    <th scope="col">Location</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col"> DOJ</th>
                                                    <th scope="col" class="text-center"> Action </th>
                                                </tr>

                                            </thead>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="tab-pane" id="bordered-long_leave_tab" role="tabpanel" aria-labelledby="home-tab_long_leave">
                            <div class="col-lg-12" id="tcp_table1">
                                <!-- <div class="col-lg-12"> -->
                                <div class="card">
                                    <div class="card-body" style="overflow-x: auto;">
                                        <table id="employee_long_leave_data" class='display dataTable'
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Emp ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile Number</th>
                                                    <th scope="col">Dept</th>
                                                    <th scope="col">Division</th>
                                                    <th scope="col">Location</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col"> DOJ</th>
                                                    <th scope="col" class="text-center"> Action </th>
                                                </tr>

                                            </thead>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="tab-pane" id="bordered-other_status_emp" role="tabpanel" aria-labelledby="home-tab_other_status_emp">
                            <div class="col-lg-12" id="tcp_table1">
                                <!-- <div class="col-lg-12"> -->
                                <div class="card">
                                    <div class="card-body" style="overflow-x: auto;">
                                        <table id="employees_other_updated_status" class='display dataTable'
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Emp ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile Number</th>
                                                    <th scope="col">Dept</th>
                                                    <th scope="col">Division</th>
                                                    <th scope="col">Location</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col"> DOJ</th>
                                                    <th scope="col"> Status</th>
                                                    <th scope="col" class="text-center"> Action </th>
                                                </tr>

                                            </thead>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane" id="bordered-all_employees" role="tabpanel" aria-labelledby="home-tab_all_employees">
                            <div class="col-lg-12" id="tcp_table1">
                                <!-- <div class="col-lg-12"> -->
                                <div class="card">
                                    <div class="card-body" style="overflow-x: auto;">
                                        <table id="all_employee_data" class='display dataTable'
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col">Emp ID</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile Number</th>
                                                    <th scope="col">Dept</th>
                                                    <th scope="col">Division</th>
                                                    <th scope="col">Location</th>
                                                    <th scope="col">Designation</th>
                                                    <th scope="col"></th>
                                                    <th scope="col"></th>
                                                    <th scope="col"></th>

                                                </tr>

                                            </thead>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>



                </div>
            </div>


            <div class="modal fade" id="ExtralargeModal" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">

                        <div class="container d-flex justify-content-between align-items-center">
                            <h1 class="modal-title mb-0"></h1>
                            <div class="ms-auto pt-2">
                                <button type="button" style="width: 20px;height: 20px;" class="btn-close"
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>


                        <div class="container-fluid pb-2">
                            <div class="row align-items-center">

                                <div class="col-md-3">
                                    <h5 class="ml-2">History </h5>
                                </div>

                                <div class="col-md-3">
                                    <h5>Employee Code: <b><span id="employee_id_history"></span></b></h5>
                                </div>


                                <div class="col-md-3">
                                    <h5>Name: <b><span id="employee_name_history"></span></b></h5>
                                </div>


                                <div class="col-md-3 d-flex align-items-center">
                                    <h5 id="empMsg" class="me-1 mb-0">Emp Photo:</h5>

                                    <div class="img-fluid ms-2" id="openEmpPhoto" style="cursor: pointer;"></div>
                                </div>


                                <div class="modal-header" style="margin-top: -23px">

                                </div>
                            </div>


                        </div>


                        {{-- <div class="modal-header">
                            <h5 class="modal-title">History Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div> --}}
                        {{-- <div class="modal-body"> --}}
                        {{-- <div class="col-lg-12"> --}}
                        {{-- <div class="card">
                                    <div class="row m-1">
                                        <div class="col-md-3">
                                        </div>
                                        <div class="col-md-3 mt-4">
                                            <div class="card-body" id="profile_images">
                                                <div id="employee_image_history_view" class="m-2">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5" id="download_emp_details">
                                            <div class="card-body" id="profile_content">
                                                <div class="employee-info mt-4">
                                                    <p>Employee Code : <span id="employee_id_history"></span></p>
                                                    <p>Name : <span id="employee_name_history"></span></p>
                                                    <p>Designation : <span id="employee_designation_history"></span>
                                                    </p>
                                                    <p>Department : <span id="employee_department_history"></span>
                                                    </p>
                                                    <p>Division : <span id="employee_division_history"></span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                        {{--
                            </div> --}}
                        {{-- </div> --}}

                        <div class="card-body">

                            <ul class="nav nav-tabs" id="borderedTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active emp_dept_div_desig_data" id="home-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-home1" type="button" role="tab" aria-controls="home"
                                        aria-selected="true">Employee Details</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link salary_access_param" id="salary-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-salary-tab" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Salary</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="history-leave-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-leave-history-tab" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Leave Summary</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="history-remark-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-remark-history-tab" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Notes</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="document-upload-tab-separation-tab11"
                                        data-bs-toggle="tab" data-bs-target="#resignation-tab11" type="button"
                                        role="tab" aria-controls="contact" aria-selected="false">Separation History</button>
                                </li>

                            </ul>

                            <div class="tab-content p-1" id="borderedTabContent">

                                <div class="tab-pane fade show active" id="bordered-home1" role="tabpanel"
                                    aria-labelledby="home-tab">

                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5></h5>
                                                <span id="btn_excel">

                                                </span>
                                            </div> --}}
                                            <div class="card-body" style="overflow-x:auto;">

                                                <table id="view_employee_history_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Emp Code</th>
                                                            {{-- <th scope="col">Date</th> --}}
                                                            <th scope="col">Request Date</th>

                                                            <th class="new_data" scope="col">Div</th>
                                                            <th class="new_data" scope="col">Dept</th>
                                                            <th class="new_data" scope="col">Desc</th>
                                                            <th scope="col">Result</th>
                                                            <th scope="col">Remark</th>
                                                              <th scope="col">Request By</th>
                                                            <th scope="col">Approver</th>
                                                            <th scope="col">Decision Date</th>

                                                        </tr>
                                                    </thead>
                                                    <!-- <tbody>
                                                        <td>19-Jun-2024</td>

                                                        <td>TPB IND</td>
                                                        <td>Area Manager</td>
                                                        <td> FOH Senior</td>
                                                        <td style="color:green;">&#10004;</td>

                                                        <td>
                                                            <button type="button"
                                                                class="btn btn-primary custom-maroon-btn"
                                                                id="openSecondModal">
                                                                <i class="fas fa-eye"></i>
                                                            </button>


                                                        <td>Ram</td>
                                                        <td>29-Oct-2024</td>
                                                        

                                                    </tbody> -->

                                                </table>


                                            </div>
                                        </div>


                                    </div>

                                </div>







                                <div class="tab-pane fade" id="bordered-profile" role="tabpanel"
                                    aria-labelledby="profile-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <!-- <div class="col-lg-12"> -->
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x:auto;">

                                                <table id="view_designation_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Designation</th>
                                                            <th scope="col">From Date</th>
                                                            <th scope="col">To Date</th>
                                                            <th scope="col">Remark</th>
                                                            <th scope="col">Approved By and Date</th>

                                                        </tr>
                                                    </thead>



                                                </table>


                                            </div>
                                        </div>

                                    </div>
                                </div>

                                {{-- payment mode --}}
                                <div class="tab-pane fade" id="bordered-contact" role="tabpanel"
                                    aria-labelledby="contact-tab">
                                    <div class="col-lg-12" id="tcp_table1">

                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x:auto;">


                                                <table id="view_department_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Date</th>
                                                            <th scope="col">Department</th>
                                                            <th scope="col">Remark</th>

                                                            <th scope="col">Approved By and Date</th>
                                                        </tr>
                                                    </thead>

                                                </table>

                                            </div>
                                        </div>

                                    </div>
                                </div>


                                <div class="tab-pane fade" id="bordered-salary-tab" role="tabpanel"
                                    aria-labelledby="salary-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card" style="overflow-x:auto;">
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5 class="card-title"></h5>
                                                <span id="btn_excel2">

                                                </span>
                                            </div> --}}

                                            <div class="card-body" style="overflow-x:auto;">
                                                <table id="view_salary_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Emp code</th>
                                                            <th scope="col">Date</th>
                                                            <th scope="col">Basic</th>
                                                            <th scope="col">Point</th>
                                                            <th scope="col">Pnt Value</th>
                                                            <th scope="col">PF</th>
                                                            <th scope="col">ESI</th>
                                                            <th scope="col">Others</th>
                                                            <th scope="col">Inc Type</th>
                                                            <th scope="col">CTC</th>
                                                            <th scope="col">Effect From</th>
                                                            <th id="l1_separate" scope="col">Result</th>
                                                            <th id="l1_separate" scope="col">L1</th>
                                                            {{-- <th id="l1_separate" scope="col">Decision Date</th>
                                                            --}}
                                                            {{-- <th id="l1_separate" scope="col">Remark L1</th> --}}
                                                            <th id="l2_separate" scope="col">Result</th>
                                                            <th id="l2_separate" scope="col">L2</th>
                                                            {{-- <th id="l2_separate" scope="col">Decision Date</th>
                                                            --}}
                                                            <th scope="col">Remark</th>

                                                        </tr>
                                                    </thead>
                                                    {{-- <tbody>
                                                        <td>20-Sep-2024</td>
                                                        <td>12000</td>
                                                        <td>2</td>
                                                        <td>2000</td>
                                                        <td>200</td>
                                                        <td>100</td>
                                                        <td>100</td>
                                                        <td>Annual Increment</td>
                                                        <td>14000</td>
                                                        <td style="color:green;">&#10004;</td>
                                                        <td>Admin</td>
                                                        <td>30-Sep-2024</td>
                                                        <td style="color:red">&#10008;</td>
                                                        <td>HR</td>
                                                        <td>30-Sep-2024</td>

                                                        <td>
                                                            <button type="button"
                                                                class="btn btn-primary custom-maroon-btn"
                                                                id="remark_employee_salary">
                                                                <i class="fas fa-eye"></i>
                                                            </button>

                                                    </tbody> --}}
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>





                                <div class="tab-pane fade" id="bordered-remark-history-tab" role="tabpanel"
                                    aria-labelledby="history-remark-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5 class="card-title"></h5>
                                                <span id="btn_excel3">

                                                </span>
                                            </div> --}}

                                            <div class="card-body" style="overflow-x: auto;">
                                                <table id="view_remark_history_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">SL</th>
                                                            <th scope="col">By</th>
                                                            <th scope="col">Date</th>
                                                            <th scope="col">Notes</th>
                                                            <th scope="col">Attached File</th>

                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" id="bordered-leave-history-tab" role="tabpanel"
                                    aria-labelledby="history-leave-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5></h5>
                                                <span id="btn_excel4">
                                                    <!-- Your content for btn_excel goes here -->
                                                </span>
                                            </div> --}}

                                            <div class="card-body" style="overflow-x: auto;">
                                                <table id="view_leave_history_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>

                                                            <th scope="col">id</th>
                                                            <th scope="col">Emp code</th>
                                                            <th scope="col">Type of Leave</th>
                                                            <th scope="col">From Date</th>
                                                            <th scope="col">To Date</th>
                                                            <th scope="col">Number of Days</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <div class="tab-pane fade" id="resignation-tab11" role="tabpanel"
                                    aria-labelledby="document-upload-tab-separation-tab11">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body">
                                                <table id="view_left_employee_separation_data11"
                                                    class="display dataTable" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Separation Date</th>
                                                            <th scope="col">Separation mode</th>
                                                            <th scope="col">Approved By</th>
                                                            <th scope="col">Remark</th>
                                                            <th scope="col">Rejoin Date</th>
                                                            <th scope="col">Rejoin Emp Code</th>
                                                            <th scope="col">Hired By</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                {{-- Document Upload --}}
                                <div class="tab-pane fade" id="bordered-document-upload-tab" role="tabpanel"
                                    aria-labelledby="document-upload-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="card-title"></div> --}}
                                            <div class="card-body" style="overflow-x: auto;">
                                                <table id="view_leave_table_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">From Date</th>
                                                            <th scope="col">To Date</th>
                                                            <th scope="col">Number of Days</th>
                                                            <th scope="col">Type of Leave</th>
                                                            <th scope="col">Remark</th>

                                                            <th scope="col">Approved Namne and date</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>

                                    </div>


                                </div>


                                <div class="tab-pane fade" id="resignation" role="tabpanel"
                                    aria-labelledby="salary-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x: auto;">
                                                <table id="view_resignation_table" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Date</th>
                                                            <th scope="col">Remark</th>
                                                            <th scope="col">Approved By </th>
                                                            <th scope="col">Approved By Date</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="openEmpPhoto_model" tabindex="-1"
                aria-labelledby="modal2Label_openEmpPhoto_model" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" id="model_emp_details_2">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal2Label_openEmpPhoto_model">Employee Photo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container d-flex justify-content-center">
                                            <div class="emp_photos_model">
                                                <!-- Ensure the image tag is properly closed -->
                                                {{-- <img src="/assets/img/uploads/335834978.jpeg" alt="Employee Photo"
                                                    class="img-fluid"> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{----}}


            <div class="modal fade" id="modal2" tabindex="-1" aria-labelledby="modal2Label" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="model_emp_details_3">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal2Label">Remark</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container">
                                            <textarea class="form-control" rows="6" name="remark_employee_details"
                                                id="remark_employee_details" readonly>
                                            {{-- hi --}}

                                            </textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>




            <div class="modal fade" id="modal_history_file" tabindex="-1" aria-labelledby="modelhistoryfiles" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="active_modelhistoryfiles">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modelhistoryfiles">Attached File</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12 d-flex justify-content-center">
                                    <div class="img-fluid ms-2" id="noteHistoryFiles" style="cursor: pointer;"></div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>




            <div class="modal fade" id="remark_employee_salary_data" tabindex="-1"
                aria-labelledby="remark_employee_salary_dataLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="model_emp_details_1">
                        <div class="modal-header">
                            <h5 class="modal-title" id="remark_employee_salary_dataLabel">Remark</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container">
                                            <textarea class="form-control" placeholder="Remark" rows="10"
                                                name="history_salary_remark" id="history_salary_remark" readonly>

                                            </textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>







            <div class="modal fade" id="left_staff_history" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">

                        {{-- <div class="modal-header">
                            <h5 class="modal-title">History Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="col-lg-12">

                            <div class="card">
                                <div class="row">

                                    <div class="col-md-3">
                                    </div>
                                    <div class="col-md-3 mt-4">
                                        <div class="card-body" id="profile_images">
                                            <div id="left_employee_image_history_view" class="m-2">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" id="download_emp_details">
                                        <div class="card-body" id="profile_content">
                                            <div class="employee-info m-2">
                                                <p>Employee Code : <span id="left_employee_id_history"></span>
                                                </p>
                                                <p>Name : <span id="left_employee_name_history"></span></p>
                                                <p>Designation : <span id="left_employee_designation_history"></span>
                                                </p>
                                                <p>Department : <span id="left_employee_department_history"></span></p>
                                                <p>Division : <span id="left_employee_division_history"></span>
                                                </p>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div> --}}



                        <div class="container d-flex justify-content-between align-items-center">
                            <h1 class="modal-title mb-0"></h1>
                            <div class="ms-auto pt-2">
                                <button type="button" style="width: 20px;height: 20px;" class="btn-close"
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>


                        <div class="container-fluid pb-2">
                            <div class="row align-items-center">

                                <div class="col-md-3">
                                    <h5 class="ml-2">History</h5>
                                </div>

                                <div class="col-md-3">
                                    <h5>Employee Code: <b><span id="left_employee_id_history"></span></b></h5>
                                </div>


                                <div class="col-md-3">
                                    <h5>Name: <b><span id="left_employee_name_history"></span></b></h5>
                                </div>


                                <div class="col-md-3 d-flex align-items-center">
                                    <h5 id="LeftempMsg" class="me-1 mb-0">Emp Photo:</h5>

                                    <div class="img-fluid ms-2" id="LeftopenEmpPhoto" style="cursor: pointer;"></div>
                                </div>


                                <div class="modal-header" style="margin-top: -23px">

                                </div>
                            </div>


                        </div>



                        <div class="card-body">

                            <ul class="nav nav-tabs" id="borderedTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab_left_staff_emp_details"
                                        data-bs-toggle="tab" data-bs-target="#bordered-home_left_staff_emp_details"
                                        type="button" role="tab" aria-controls="home" aria-selected="true">Employee
                                        Approval</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="salary-tab_left_staff" data-bs-toggle="tab"
                                        data-bs-target="#bordered-salary-tab_left_staff" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Salary</button>
                                </li>


                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="document-upload-tab-separation-tab"
                                        data-bs-toggle="tab" data-bs-target="#resignation-tab" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Separation</button>

                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="history-left-staff-leave-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-left-staff-leave-history-tab" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Leave Summary</button>
                                </li>


                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="document-left-staff-remark-tab" data-bs-toggle="tab"
                                        data-bs-target="#left_staff_remark-tab" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Remark</button>


                                </li>




                            </ul>



                            <div class="tab-content pt-1" id="borderedTabContent">

                                <div class="tab-pane fade show active" id="bordered-home_left_staff_emp_details"
                                    role="tabpanel" aria-labelledby="home-tab_left_staff_emp_details">

                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5></h5>
                                                <span id="btn_excel_left">

                                                </span>
                                            </div> --}}
                                            {{-- <div class="card-title"></div> --}}
                                            <div class="card-body" style="overflow-x:auto;">
                                                <table id="view_left_employee_history_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Emp Code</th>
                                                            {{-- <th scope="col">Date</th> --}}
                                                            <th scope="col">Request Date</th>

                                                            <th class="new_data" scope="col">Div</th>
                                                            <th class="new_data" scope="col">Dept</th>
                                                            <th class="new_data" scope="col">Desc</th>
                                                            <th scope="col">Result</th>
                                                            <th scope="col">Remark</th>
                                                            <th scope="col">Approver</th>
                                                            <th scope="col">Decision Date</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>




                                <div class="tab-pane fade" id="bordered-salary-tab_left_staff" role="tabpanel"
                                    aria-labelledby="salary-tab_left_staff">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="card-title"></div> --}}
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5 class="card-title"></h5>
                                                <span id="btn_excel2_left">

                                                </span>
                                            </div> --}}
                                            <div class="card-body">
                                                <table id="view_left_employee_salary_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Emp code</th>
                                                            <th scope="col">Date</th>
                                                            <th scope="col">Basic</th>
                                                            <th scope="col">Point</th>
                                                            <th scope="col">Pnt Value</th>
                                                            <th scope="col">PF</th>
                                                            <th scope="col">ESI</th>
                                                            <th scope="col">Others</th>
                                                            <th scope="col">Inc Type</th>
                                                            <th scope="col">CTC</th>
                                                            <th scope="col">Effect From</th>
                                                            <th id="l1_separate" scope="col">Result</th>
                                                            <th id="l1_separate" scope="col">L1</th>
                                                            {{-- <th id="l1_separate" scope="col">Decision Date</th>
                                                            --}}
                                                            {{-- <th id="l1_separate" scope="col">Remark L1</th> --}}
                                                            <th id="l2_separate" scope="col">Result</th>
                                                            <th id="l2_separate" scope="col">L2</th>
                                                            {{-- <th id="l2_separate" scope="col">Decision Date</th>
                                                            --}}
                                                            <th scope="col">Remark</th>

                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="resignation-tab" role="tabpanel"
                                    aria-labelledby="document-upload-tab-separation-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5 class="card-title"></h5>
                                                <span id="btn_excel3_left_staff_data">

                                                </span>
                                            </div> --}}
                                            <div class="card-body">
                                                <table id="view_left_employee_separation_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Separation Date</th>
                                                            <th scope="col">Separation mode</th>
                                                            <th scope="col">Approved By</th>
                                                            <th scope="col">Remark</th>
                                                            <th scope="col">Rejoin Date</th>
                                                            <th scope="col">Rejoin Emp Code</th>
                                                            <th scope="col">Hired By</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" id="bordered-left-staff-leave-history-tab" role="tabpanel"
                                    aria-labelledby="history-left-staff-leave-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            {{-- <div class="card-title"></div> --}}
                                            <div class="card-body">
                                                <table id="view_left_staff_leave_history_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">id</th>
                                                            <th scope="col">Type of Leave</th>
                                                            <th scope="col">From Date</th>
                                                            <th scope="col">To Date</th>
                                                            <th scope="col">Number of Days</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" id="left_staff_remark-tab" role="tabpanel"
                                    aria-labelledby="document-left-staff-remark-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <!-- <div class="card-title"></div> -->
                                            {{-- <div class="d-flex justify-content-between">
                                                <h5 class="card-title"></h5>
                                                <span id="left_remark_btn_excel3">

                                                </span>
                                            </div> --}}
                                            <div class="card-body">
                                                <table id="view_left_remark_history_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">SL</th>
                                                            <th scope="col">bY</th>
                                                            <th scope="col">Notes</th>
                                                            <th scope="col">Attached File</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>



            <div class="modal fade" id="Left_openEmpPhoto_model" tabindex="-1"
                aria-labelledby="Left_modal2Label_openEmpPhoto_model" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" id="model_emp_details_2">
                        <div class="modal-header">
                            <h5 class="modal-title" id="Left_modal2Label_openEmpPhoto_model">Employee Photo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container d-flex justify-content-center">
                                            <div class="Left_emp_photos_model">
                                                <!-- Ensure the image tag is properly closed -->
                                                {{-- <img src="/assets/img/uploads/335834978.jpeg" alt="Employee Photo"
                                                    class="img-fluid"> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="modal_history_file_left" tabindex="-1" aria-labelledby="modelhistoryfiles_left" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="left_modelhistoryfiles">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modelhistoryfiles_left">Attached File</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view_left" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12 d-flex justify-content-center">
                                    <div class="img-fluid ms-2" id="noteHistoryFiles_left" style="cursor: pointer;"></div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>




            <div class="modal fade" id="modal2_left" tabindex="-1" aria-labelledby="modal2Label_left"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal2Label_left">Remark</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container">
                                            <textarea class="form-control" rows="6" name="remark_employee_details_left"
                                                id="remark_employee_details_left" readonly>

                                            </textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>



            <div class="modal fade" id="remark_employee_salary_data_left" tabindex="-1"
                aria-labelledby="remark_employee_salary_dataLabel_left" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="history_left_model">
                        <div class="modal-header">
                            <h5 class="modal-title" id="remark_employee_salary_dataLabel_left">Remark</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container">
                                            <textarea class="form-control" placeholder="Remark" rows="10"
                                                name="history_salary_remark_left" id="history_salary_remark_left"
                                                readonly>

                                            </textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>



            <div class="modal fade" id="ExtralargeModal3" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Update Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        {{-- <div class="modal-body"> --}}
                        <div class="col-lg-12">
                            <div class="card">
                                {{-- <div class="card-title"></div> --}}
                                <div class="row ">
                                    <div class="col-md-3">

                                    </div>
                                    <div class="col-md-3 mt-4">
                                        <div class="card-body" id="profile_images_2">
                                            <div id="employee_image_update_view_2" class="m-2">
                                                {{-- <img src="/images/men3.png"> --}}

                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-5" id="download_emp_details_2">
                                        <div class="card-body" id="profile_content">
                                            <div class="employee-info mt-4">
                                                <p>Employee Code : <span id="employee_id"></span></p>
                                                <p>Name : <span id="employee_name"></span></p>
                                                <p>Designation : <span id="employee_designation"></span></p>
                                                <p>Department : <span id="employee_department"></span></p>
                                                <p>Division : <span id="employee_division"></span></p>
                                                <p>DOJ : <span id="employee_doj"></span></p>
                                            </div>

                                        </div>
                                    </div>



                                </div>
                            </div>
                        </div>



                        {{--
                        </div> --}}

                        <div class="card-body">

                            <ul class="nav nav-tabs" id="borderedTab" role="tablist">

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active emp_dept_div_designation_tab" id="home-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-home3" type="button" role="tab" aria-controls="home"
                                        aria-selected="true">Employee Details</button>
                                </li>


                                <li class="nav-item" role="presentation">
                                    <button class="nav-link sal_param" id="salary-tab" data-bs-toggle="tab"
                                        data-bs-target="#bordered-salary-tab3" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Salary</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="document-upload-tab" data-bs-toggle="tab"
                                        data-bs-target="#resignation3" type="button" role="tab" aria-controls="contact"
                                        aria-selected="false">Separation</button>

                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="update_remark" data-bs-toggle="tab"
                                        data-bs-target="#bordered-remark" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Notes</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link second_sub_nav" id="update_recent_history" data-bs-toggle="tab"
                                        data-bs-target="#bordered-recent-history" type="button" role="tab"
                                        aria-controls="contact" aria-selected="false">Recent History</button>
                                </li>

                            </ul>

                            <div class="tab-content pt-2" id="borderedTabContent">

                                <div class="tab-pane fade show active" id="bordered-home3" role="tabpanel"
                                    aria-labelledby="home-tab">

                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x:auto;">


                                                <form class="row g-3" id="employee_request_to_approval">

                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="hidden" id="hidden_emp_code1" name="hidden_emp_code1">

                                                    <div class="col-md-3 mb-3">

                                                        <div class="form-floating">
                                                            <input type="hidden" id="hidden_emp_approval_date"
                                                                name="hidden_emp_approval_date">
                                                            <input type="text" class="form-control"
                                                                id="approval_date_emp" name="approval_date_emp"
                                                                placeholder="From Date" autocomplete="off" required=""
                                                                readonly>
                                                            <label for="Basic">Request Date</label>

                                                            <span id="error_1"></span>
                                                        </div>
                                                    </div>




                                                    <div class="col-md-3">
                                                        <div class="form-floating ">

                                                            <select class="form-select" id="division_approval"
                                                                name="division_approval" aria-label=""
                                                                autocomplete="off" required="">

                                                            </select>

                                                            <label for="floatingName">Division</label>
                                                            <span id="error_2"></span>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="form-floating ">

                                                            <select class="form-select" id="designation_approval"
                                                                name="designation_approval" aria-label=""
                                                                autocomplete="off" required="">

                                                            </select>

                                                            <label for="floatingName">Designation</label>
                                                            <span id="error_3"></span>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="form-floating ">

                                                            <select class="form-select" id="department_approval"
                                                                name="department_approval" aria-label=""
                                                                autocomplete="off" required="">

                                                            </select>

                                                            <label for="floatingName">Department</label>
                                                            <span id="error_4"></span>

                                                        </div>
                                                    </div>




                                                    <div class="text-center mb-3">
                                                        <button type="submit" class="btn btn-primary mt-2 mb-3">Request
                                                            for
                                                            Approval</button>
                                                        <button type="button"
                                                            onclick="reset_employee_request_to_approve();"
                                                            class="btn btn-primary mt-2 mb-3">Reset</button>
                                                        <input type="hidden" id="edit_reset_employee_request_to_approve"
                                                            name="edit_reset_employee_request_to_approve">

                                                    </div>


                                                </form>

                                            </div>
                                        </div>

                                    </div>

                                </div>


                                <div class="tab-pane fade" id="bordered-salary-tab3" role="tabpanel"
                                    aria-labelledby="salary-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <form class="row g-3" id="salary_upodate_employee" method="POST">

                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                                <input type="hidden" id="hr_access_token"
                                                    name="hr_access_token">
                                                <input type="hidden" id="l1_disapproved_row_id"
                                                    name="l1_disapproved_row_id">

                                                <div class="card-body">

                                                    <div class="row m-4">

                                                        <div class="col-md-5 mb-1 ml-md-3">
                                                            <h5 class="card-title mb-1 text-center">Current Salary</h5>

                                                            <table id="custom-table" class="table table-bordered">
                                                                <input type="hidden" id="hidden_employee_id_salary"
                                                                    name="hidden_employee_id_salary">
                                                                <input type="hidden" id="current_hidden_employee_name"
                                                                    name="current_hidden_employee_name">

                                                                {{-- <input type="hidden" id="salary_point_values"
                                                                    name="salary_point_values"> --}}

                                                                <tbody>
                                                                    <tr>
                                                                        <td>Basic <span class="required_field">*</span>
                                                                        </td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="current_salary_basic"
                                                                                name="current_salary_basic"
                                                                                autocomplete="OFF" required="" readonly>

                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Points <span class="required_field">*</span>
                                                                        </td>
                                                                        <td>
                                                                            <select class="form-select"
                                                                                id="current_salary_points"
                                                                                name="current_salary_points"
                                                                                aria-label="" autocomplete="off"
                                                                                required="" disabled>
                                                                                <option value="">Select</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                                <option value="3">3</option>
                                                                                <option value="4">4</option>
                                                                                <option value="5">5</option>
                                                                                <option value="6">6</option>
                                                                                <option value="7">7</option>
                                                                                <option value="8">8</option>
                                                                                <option value="9">9</option>
                                                                                <option value="10">10</option>
                                                                            </select>

                                                                            {{-- <span class="required_field">*</span>
                                                                            --}}
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Points Value</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="current_salary_point_values"
                                                                                name="current_salary_point_values"
                                                                                autocomplete="OFF" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>Total Salary</b></td>
                                                                        <td>
                                                                            <input type="text" class="form-control"
                                                                                id="current_calculate_total_salary"
                                                                                name="current_calculate_total_salary"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>PF Employer Contribution</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="current_pf_update"
                                                                                name="current_pf_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>ESI</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="current_esi_update"
                                                                                name="current_esi_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>


                                                                    <tr>
                                                                        <td>Other Allowance</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="current_other_allowance_update"
                                                                                name="current_other_allowance_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>CTC</b></td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="current_calculate_total_ctc"
                                                                                name="current_calculate_total_ctc"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>

                                                                    <tr style="display: none">
                                                                        <td>Bonus</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="current_bonus_update"
                                                                                name="current_bonus_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>




                                                                    <tr style="display: none">
                                                                        <td colspan="2"
                                                                            class="text-center colored_data">Monthly
                                                                            Deduction</td>
                                                                        {{-- <td><input type="text" class="form-control"
                                                                                id="pf_deduction" name="pf_deduction"
                                                                                autocomplete="OFF">
                                                                        </td> --}}

                                                                    </tr>
                                                                    {{-- <tr>
                                                                        <td>PF</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="monthly_pf_deduction_update_current"
                                                                                name="monthly_pf_deduction_update_current"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr> --}}
                                                                    <tr style="display: none">
                                                                        <td>Employer Contribution</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="current_employee_contribution_deduction"
                                                                                name="current_employee_contribution_deduction"
                                                                                autocomplete="OFF" readonly>

                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>Employee Share</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="current_employeer_share_deduction"
                                                                                name="current_employeer_share_deduction"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>ESI</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_esi_deduction_update"
                                                                                name="monthly_esi_deduction_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>TDS</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_tds_deduction_update"
                                                                                name="monthly_tds_deduction_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>PT</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_pt_deduction_update"
                                                                                name="monthly_pt_deduction_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>Other </td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_other_deduction_update"
                                                                                name="monthly_other_deduction_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>

                                                                    <tr style="display: none">
                                                                        <td>Total Deduction</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="total_monthly_deduction_update"
                                                                                name="total_monthly_deduction_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>Total Payable</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="total_pable_update"
                                                                                name="total_pable_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>

                                                                    {{-- <tr>
                                                                        <td>CTC Deduction</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="ctc_deduction_update_current"
                                                                                name="ctc_deduction_update_current"
                                                                                autocomplete="OFF" readonly></td>
                                                                    </tr>
                                                                    --}}
                                                                    <tr id="info_current" style="display: none">
                                                                        <td colspan="2"
                                                                            class="text-center colored_data">PF
                                                                            Information</td>


                                                                    </tr>
                                                                    <tr id="pf_update_one_current"
                                                                        style="display: none">
                                                                        <td>PF Number</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="pf_number_update"
                                                                                name="pf_number_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr>

                                                                    <tr id="uan_update_two_current"
                                                                        style="display: none">
                                                                        <td>UAN Number</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="uan_number_update"
                                                                                name="uan_number_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr>



                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div class="col-md-1">
                                                        </div>

                                                        <div class="col-md-5 mb-1 ml-md-3">
                                                            <h5 class="card-title mb-1 text-center">New Request</h5>

                                                            <table id="custom-table" class="table table-bordered">
                                                                <input type="hidden" id="hidden_employee_id_salary"
                                                                    name="hidden_employee_id_salary">
                                                                <input type="hidden" id="hidden_employee_name"
                                                                    name="hidden_employee_name">

                                                                {{-- <input type="hidden" id="salary_point_values"
                                                                    name="salary_point_values"> --}}

                                                                <tbody>
                                                                    <tr>
                                                                        <td>Basic <span class="required_field">*</span>
                                                                        </td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="salary_basic" name="salary_basic"
                                                                                autocomplete="OFF"
                                                                                oninput="formated_input(this)"
                                                                                required="">

                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Points <span class="required_field">*</span>
                                                                        </td>
                                                                        <td>
                                                                            <select class="form-select"
                                                                                id="salary_points" name="salary_points"
                                                                                aria-label="" autocomplete="off"
                                                                                required="">
                                                                                <option value="">Select</option>
                                                                                <option value="1">1</option>
                                                                                <option value="2">2</option>
                                                                                <option value="3">3</option>
                                                                                <option value="4">4</option>
                                                                                <option value="5">5</option>
                                                                                <option value="6">6</option>
                                                                                <option value="7">7</option>
                                                                                <option value="8">8</option>
                                                                                <option value="9">9</option>
                                                                                <option value="10">10</option>
                                                                            </select>

                                                                            {{-- <span class="required_field">*</span>
                                                                            --}}
                                                                        </td>

                                                                    </tr>
                                                                    <tr>
                                                                        <td>Points Value</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="salary_point_values"
                                                                                name="salary_point_values"
                                                                                oninput="formated_input(this)"
                                                                                autocomplete="OFF" readonly></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>Total Salary</b></td>
                                                                        <td>
                                                                            <input type="text" class="form-control"
                                                                                id="calculate_total_salary"
                                                                                name="calculate_total_salary"
                                                                                oninput="formated_input(this)"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>PF Employer Contribution</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="pf_update" name="pf_update"
                                                                                oninput="formated_input(this)"
                                                                                autocomplete="OFF">
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>ESI</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="esi_update" name="esi_update"
                                                                                oninput="formated_input(this)"
                                                                                autocomplete="OFF">
                                                                        </td>
                                                                    </tr>


                                                                    <tr>
                                                                        <td>Other Allowance</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="other_allowance_update"
                                                                                name="other_allowance_update"
                                                                                oninput="formated_input(this)"
                                                                                autocomplete="OFF">
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>CTC</b></td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="calculate_total_ctc"
                                                                                name="calculate_total_ctc"
                                                                                oninput="formated_input(this)"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td>Type of Increment <span
                                                                                class="required_field">*</span></td>
                                                                        <td>
                                                                            <select class="form-select"
                                                                                id="type_of_increment"
                                                                                name="type_of_increment" aria-label=""
                                                                                autocomplete="off" required="" onchange="changeTextColor()">
                                                                                <option value="">Select</option>
                                                                                <option value="Annual">Annual
                                                                                </option>
                                                                                <option value="6 Month">6
                                                                                    Month </option>

                                                                            </select>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Incremented Value</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="incremented_value"
                                                                                name="incremented_value"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>

                                                                    <tr style="display: none">
                                                                        <td>Bonus</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="bonus_update" name="bonus_update"
                                                                                autocomplete="OFF">
                                                                        </td>
                                                                    </tr>


                                                                    <tr style="display: none">
                                                                        <td colspan="2"
                                                                            class="text-center colored_data">Monthly
                                                                            Deduction</td>
                                                                        {{-- <td><input type="text" class="form-control"
                                                                                id="pf_deduction" name="pf_deduction"
                                                                                autocomplete="OFF">
                                                                        </td> --}}

                                                                    </tr>
                                                                    {{-- <tr>
                                                                        <td>PF</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="monthly_pf_deduction_update_current"
                                                                                name="monthly_pf_deduction_update_current"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr> --}}
                                                                    <tr style="display: none">
                                                                        <td>Employer Contribution</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="employee_contribution_deduction"
                                                                                name="employee_contribution_deduction"
                                                                                autocomplete="OFF">

                                                                        </td>

                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>Employee Share</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="employeer_share_deduction"
                                                                                name="employeer_share_deduction"
                                                                                autocomplete="OFF">
                                                                        </td>

                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>ESI</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_esi_deduction_update"
                                                                                name="monthly_esi_deduction_update"
                                                                                autocomplete="OFF">
                                                                        </td>

                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>TDS</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_tds_deduction_update"
                                                                                name="monthly_tds_deduction_update"
                                                                                autocomplete="OFF">
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>PT</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_pt_deduction_update"
                                                                                name="monthly_pt_deduction_update"
                                                                                autocomplete="OFF">
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>Other </td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="monthly_other_deduction_update"
                                                                                name="monthly_other_deduction_update"
                                                                                autocomplete="OFF">
                                                                        </td>
                                                                    </tr>

                                                                    <tr style="display: none">
                                                                        <td>Total Deduction</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="total_monthly_deduction_update"
                                                                                name="total_monthly_deduction_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>
                                                                    <tr style="display: none">
                                                                        <td>Total Payable</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="total_pable_update"
                                                                                name="total_pable_update"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>
                                                                    </tr>

                                                                    {{-- <tr>
                                                                        <td>CTC Deduction</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="ctc_deduction_update_current"
                                                                                name="ctc_deduction_update_current"
                                                                                autocomplete="OFF" readonly></td>
                                                                    </tr>
                                                                    --}}
                                                                    <tr id="pf_info_data" style="display: none">
                                                                        <td colspan="2"
                                                                            class="text-center colored_data">PF
                                                                            Information</td>


                                                                    </tr>
                                                                    <tr id="pf_update_one" style="display: none">
                                                                        <td>PF Number</td>
                                                                        <td> <input type="text" class="form-control"
                                                                                id="pf_number_update"
                                                                                name="pf_number_update"
                                                                                autocomplete="OFF">
                                                                        </td>

                                                                    </tr>

                                                                    <tr id="uan_update_two" style="display: none">
                                                                        <td>UAN Number</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="uan_number_update"
                                                                                name="uan_number_update"
                                                                                autocomplete="OFF">
                                                                        </td>

                                                                    </tr>

                                                                    {{-- <tr
                                                                        id="employee_contribution_update_three_current">
                                                                        <td>Employee Contribution</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="employee_contribution_update_current"
                                                                                name="employee_contribution_update_current"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr>

                                                                    <tr
                                                                        id="employeer_contribution_update_three_current">
                                                                        <td>Employeer Contribution</td>
                                                                        <td><input type="text" class="form-control"
                                                                                id="employeer_contribution_update_current"
                                                                                name="employeer_contribution_update_current"
                                                                                autocomplete="OFF" readonly>
                                                                        </td>

                                                                    </tr> --}}

                                                                </tbody>
                                                            </table>
                                                        </div>



                                                    </div>



                                                    <div class="row m-4">
                                                        <div class="col-md-5 mb-1 ml-md-3">
                                                            <table id="custom-table" class="table table-bordered" style="width: 100%;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 50%;"><b>Current Designation </b>
                                                                        </td>
                                                                        <td style="width: 50%;">

                                                                            <select class="form-select" id="current_salary_designation_approval_hr"
                                                                                name="current_salary_designation_approval_hr" aria-label=""
                                                                                autocomplete="off" required="" disabled>

                                                                            </select>


                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div class="col-md-1">
                                                        </div>

                                                        <div class="col-md-5 mb-1 ml-md-3">
                                                            <table id="custom-table" class="table table-bordered" style="width: 100%;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td style="width: 50%;"><b>New Designation</b>
                                                                        </td>
                                                                        <td style="width: 50%;"> <select class="form-select" id="new_salary_designation_approval_hr"
                                                                                name="new_salary_designation_approval_hr" aria-label=""
                                                                                autocomplete="off" onchange="changeTextColorDesignation()" required="">

                                                                            </select>

                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>



                                                    </div>


                                                    <div class="row m-4">

                                                        <div class="col-md-4 mb-3">
                                                            <div class="form-floating">

                                                                <input type="text" class="form-control" id="test_score"
                                                                    name="test_score" autocomplete="off" value="">
                                                                <label for="Basic">Test Score</label>

                                                                {{-- <span id="error_test_score"></span> --}}

                                                            </div>
                                                        </div>


                                                        <div class="col-md-4 mb-3">
                                                            <div class="form-floating">
                                                                <input type="hidden" id="hidden_payable_salary_date"
                                                                    name="hidden_payable_salary_date">
                                                                <input type="text" class="form-control"
                                                                    id="payable_salary_date" name="payable_salary_date"
                                                                    placeholder="From Date" autocomplete="off"
                                                                    required="" readonly>
                                                                <label for="Basic">Request Date</label>

                                                                <span id="error_payable_date"></span>

                                                            </div>
                                                        </div>


                                                        <div class="col-md-4 mb-3">
                                                            <div class="form-floating">
                                                                <input type="hidden" id="hidden_applicable_salary_date"
                                                                    name="hidden_applicable_salary_date">
                                                                <input type="text" class="form-control"
                                                                    id="applicable_salary_date"
                                                                    name="applicable_salary_date"
                                                                    placeholder="From Date" autocomplete="off"
                                                                    required="" readonly>
                                                                <label for="Basic">Applicable Month</label>

                                                                <span id="error_applicable_date"></span>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-4 mb-3">

                                                            <h5 class="card-title p-2">Note :</h5>
                                                            <div class="form-floating">
                                                                <textarea class="form-control" placeholder="Notes"
                                                                    rows="4" name="hr_remark_data"
                                                                    id="hr_remark_data"></textarea>
                                                                <label for="hr_remark_data">Notes</label>
                                                            </div>
                                                        </div>


                                                        <div class="col-md-4 mb-3" id="hidden_l1_note">
                                                            <div class="form-floating">

                                                                <h5 class="card-title p-2">L1 Note By : <span
                                                                        id="note_l1_approver_name"> </span></h5>

                                                                {{-- <div id="l1_notes" class="m-1 text-justify">
                                                                </div> --}}

                                                                <textarea class="form-control" placeholder="History"
                                                                    rows="4" name="l1_notes"
                                                                    id="l1_notes"></textarea>
                                                            </div>
                                                        </div>



                                                        <div class="col-md-4 mb-3" id="hidden_l2_note">
                                                            <div class="form-floating">
                                                                <span style="color: #BA434D;">L2 Note By : </span><span
                                                                    id="note_l2_approver_name"> </span><br>
                                                                <div id="l2_notes" class="m-1 text-justify">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4 mb-3">

                                                            <h5 class="card-title p-2">Salary History <i class="fas fa-info-circle" style="cursor: pointer;" id="hide_icon" onclick="openAllPreviousSalary();"></i></h5>
                                                            <div class="form-floating">
                                                                <textarea class="form-control" placeholder="History"
                                                                    rows="4" name="emp_master_remark"
                                                                    id="emp_master_remark"></textarea>
                                                                <label for="emp_master_remark">History</label>
                                                            </div>
                                                            <span id="error_emp_master_remark"></span>
                                                        </div>


                                                        <div class="col-md-4 mb-3" id="hide_l2_rejection_reason">

                                                            <h5 class="card-title p-2">L2 Rejection Reason :</h5>
                                                            <div class="form-floating">
                                                                <textarea class="form-control" placeholder="History"
                                                                    rows="4" name="l2_reject_reason"
                                                                    id="l2_reject_reason"></textarea>
                                                                <label for="l2_reject_reason">Reason</label>
                                                            </div>
                                                            <span id="error_l2_reject_reason"></span>
                                                        </div>



                                                        <div class="text-center mb-3">
                                                            <button type="submit" id="approval" value="1"
                                                                class="btn btn-primary mt-2">Request for
                                                                Approval</button>
                                                            <button type="button" onclick="reset_salary();"
                                                                class="btn btn-primary mt-2">Reset</button>


                                                        </div>

                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="resignation3" role="tabpanel"
                                    aria-labelledby="salary-tab">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x:auto;">


                                                <form class="row g-3" id="update_employee_resignation" method="POST" enctype="multipart/form-data">

                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="hidden" id="hidden_employee_id_resignation"
                                                        name="hidden_employee_id_resignation">
                                                    <input type="hidden" id="hidden_status_update"
                                                        name="hidden_status_update">

                                                    <input type="hidden" id="hidden_seperation_mode_value"
                                                        name="hidden_seperation_mode_value">

                                                    {{-- --}}
                                                    <input type="hidden" id="hidden_approved_resignation_date"
                                                        name="hidden_approved_resignation_date">
                                                    <input type="hidden" class="form-control"
                                                        id="approved_resignation_date"
                                                        name="approved_resignation_date" placeholder="From Date"
                                                        autocomplete="off" required="" readonly>

                                                    {{-- --}}

                                                    <input type="hidden" class="form-control"
                                                        id="resignation_approver_name"
                                                        name="resignation_approver_name" placeholder="From Date"
                                                        autocomplete="off" required="" readonly>


                                                    <div class="col-md-4 mb-1">
                                                        <div class="form-floating">
                                                            <select class="form-select" id="mode_of_separation"
                                                                name="mode_of_separation" aria-label=""
                                                                autocomplete="off" required="">

                                                            </select>
                                                            <label for="floatingName">Mode of Separation</label>
                                                            <span id="error_mode_of_separation"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mb-1 " id="separation_date">
                                                        <div class="form-floating">
                                                            <input type="hidden" id="hidden_resignation_date"
                                                                name="hidden_resignation_date">
                                                            <input type="text" class="form-control"
                                                                id="resignation_date" name="resignation_date"
                                                                placeholder="From Date" autocomplete="off" required=""
                                                                readonly>
                                                            <label for="Basic">Resignation Date</label>

                                                            <span id="projectIDSelectError03321"></span>
                                                        </div>
                                                    </div>


                                                    <div class="col-md-4 mb-1" id="leave_date_toggle">
                                                        <div class="form-floating">
                                                            <input type="hidden" id="hidden_leave_date"
                                                                name="hidden_leave_date">
                                                            <input type="text" class="form-control" id="leave_date"
                                                                name="leave_date" placeholder="From Date"
                                                                autocomplete="off" required="" readonly>
                                                            <label for="Basic">Leaving Date</label>

                                                            <span id="projectIDSelectError_leave_date"></span>

                                                        </div>
                                                    </div>


                                                    <div class="col-md-4 mb-1" id="active_date_toggle">
                                                        <div class="form-floating">
                                                            <input type="hidden" id="hidden_active_date"
                                                                name="hidden_active_date">
                                                            <input type="text" class="form-control" id="active_date"
                                                                name="active_date" placeholder="From Date"
                                                                autocomplete="off" required="" readonly>
                                                            <label for="Basic">Active Date</label>

                                                            <span id="projectIDSelectError_active_date"></span>

                                                        </div>
                                                    </div>



                                                    <div class="col-md-4 mb-1" id="from_dates_toggle">
                                                        <div class="form-floating">
                                                            <input type="hidden" id="hidden_from_dates"
                                                                name="hidden_from_dates">
                                                            <input type="text" class="form-control" id="fromdate"
                                                                name="fromdate" onchange="selectDate();" placeholder="From Date"
                                                                autocomplete="off" required="" readonly>
                                                            <label for="Basic" id="date_of_resignation">From Date</label>

                                                            <span id="projectIDSelectError_from_dates"></span>

                                                        </div>
                                                    </div>



                                                    <div class="col-md-4 mb-1" id="to_dates_toggle">
                                                        <div class="form-floating">
                                                            <input type="hidden" id="hidden_to_dates"
                                                                name="hidden_to_dates">
                                                            <input type="text" class="form-control" id="todate"
                                                                name="todate" placeholder="From Date"
                                                                autocomplete="off" onchange="selectToDate();" required="" readonly>
                                                            <label for="Basic" id="date_of_leaving">To Date</label>

                                                            <span id="projectIDSelectError_to_dates"></span>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-floating">

                                                            <div class="textarea-container">
                                                                <textarea class="form-control" placeholder="Notes"
                                                                    rows="4" name="resign_text_area"
                                                                    id="resign_text_area"></textarea>

                                                            </div>
                                                            <span id="projectIDSelectError03322"></span>

                                                        </div>
                                                    </div>



                                                    <div class="col-md-5 " id="display_resignation_attached_file">
                                                        <span>Resignation Letter</span>


                                                    </div>




                                                    <div class="row m-1" id="file_attach_hidden" style="justify-content: center;">
                                                        <div class="col-md-2">
                                                            <div class="form-floating" id="resign_left_style">
                                                                <label class="upload-file-button1">Upload File</label>
                                                                <input type="file" class="upload-file-button_resign" id="resign_file_attach" name="resign_file_attach" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">
                                                            </div>
                                                            <span id="resign_file_attach_error"></span>
                                                        </div>
                                                    </div>


                                                    <div class="text-center mb-4">
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                        <button type="reset" onclick="reset_separation_data();"
                                                            class="btn btn-primary">Reset</button>
                                                        <input type="hidden" id="btn_reset_separation_data"
                                                            name="edit_reset_id">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- update remark -->




                                <div class="tab-pane fade" id="bordered-remark" role="tabpanel"
                                    aria-labelledby="update_remark">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x:auto;">

                                                <form class="row g-3" id="update_employee_remark" method="POST">

                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="hidden" id="employee_code" name="employee_code">

                                                    <div class="col-md-12">
                                                        <div class="form-floating">
                                                            <div class="textarea-container">
                                                                <textarea class="form-control" placeholder="Notes"
                                                                    rows="4" name="emp_update_remark"
                                                                    id="emp_update_remark"></textarea>

                                                            </div>
                                                            <span id="projectemp_update_remark"></span>

                                                        </div>
                                                    </div>

                                                    <div class="row m-1">
                                                        <div class="col-md-2">
                                                            <div class="form-floating">

                                                                <input type="file" class="upload-file-button"
                                                                    id="attach_note_file" name="attach_note_file"
                                                                    accept="image/*">

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="text-center mb-4">
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                        <button type="reset" class="btn btn-primary">Reset</button>
                                                        <input type="hidden" id="btn_reset_separation_data"
                                                            name="edit_reset_id">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="tab-pane fade" id="bordered-recent-history" role="tabpanel"
                                    aria-labelledby="update_recent_history">
                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x:auto;">

                                                <table id="view_recent_history_data" class="display dataTable"
                                                    style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>
                                                            <th scope="col"></th>


                                                        </tr>
                                                    </thead>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>




                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>


            <div
                class="modal fade"
                id="recent_tab_remark_employee_details"
                tabindex="-1"
                aria-labelledby="recent_tab_remark_employee_detailsLabels"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="recent_tabs_model_emp_details_1">
                        <div class="modal-header">
                            <h5 class="modal-title" id="recent_tab_remark_employee_detailsLabels"></h5>
                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container">
                                            <textarea
                                                class="form-control"
                                                placeholder="Remark"
                                                rows="10"
                                                name="recent_tabs_history_salary_remark"
                                                id="recent_tabs_history_salary_remark"
                                                readonly></textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>







            <div class="modal fade" id="ExtralargeEdit" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Edit Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="col-lg-12">


                                <form class="row g-3" id="hr_tools">
                                    <input type="hidden" value="{{ csrf_token() }}" name="_token">
                                    <div class="card">
                                        <div class="card-title"></div>

                                        <div class="row ">
                                            <div class="col-md-1">

                                            </div>



                                            <div class="row m-3">
                                                <div class="row">
                                                    <div class="col-md-3 m-1">
                                                        <div class="form-floating">
                                                            <div id="image_preview"></div>
                                                            <span id="edit_error_1"></span>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row m-3">
                                                    <div class="col-md-3">
                                                        <div class="form-floating">

                                                            <input type="file" class="upload-file-button"
                                                                id="employee_photo_input" name="employee_photo"
                                                                accept="image/*">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row m-2 p-2 mr-2" id="edit_emp_table">



                                            <table class="table table-bordered m-3" id="preview_table" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center p-4" colspan="2">Employee Details</th>

                                                    </tr>
                                                    <tr>
                                                        <td>Employee ID Number :<input type="hidden"
                                                                class="form-control" id="employee_old_photo"
                                                                name="employee_old_photo" autocomplete="OFF" readonly>
                                                            <input type="text" class="form-control"
                                                                id="edit_employee_id" name="edit_employee_id"
                                                                autocomplete="OFF" readonly> <span class="required-symbol">*</span><span
                                                                id="edit_error_2"></span>

                                                        </td>
                                                        <td>Employee Name as Per Aadhar : <input type="text"
                                                                class="form-control" id="emp_name" name="emp_name"
                                                                autocomplete="OFF"> <span class="required-symbol">*</span> <span id="edit_error_3"></span></td>
                                                    </tr>
                                                    <tr>

                                                        <td>Date of Birth : <input type="hidden"
                                                                id="hidden_date_of_birth"
                                                                name="hidden_date_of_birth"><input type="text"
                                                                class="form-control" id="edit_dob" name="edit_dob"
                                                                autocomplete="OFF" required readonly> <span class="required-symbol">*</span><span
                                                                id="edit_error_4"></span></td>
                                                        <td>Mobile Number : <input type="text" class="form-control"
                                                                id="edit_mobile_number" name="edit_mobile_number"
                                                                autocomplete="OFF" required> <span class="required-symbol">*</span><span
                                                                id="edit_error_7"></span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gender : <select class="form-select" id="edit_gender"
                                                                name="edit_gender" aria-label="" autocomplete="off"
                                                                required="">

                                                                <option value="Male">Male
                                                                </option>
                                                                <option value="Female">Female
                                                                </option>
                                                                <option value="Others">Others
                                                                </option>

                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_5"></span>
                                                        </td>
                                                        <td>Date of Joining : <input type="hidden"
                                                                id="edit_hidden_date_of_join"
                                                                name="edit_hidden_date_of_join"> <input type="text"
                                                                class="form-control" id="edit_doj" name="edit_doj"
                                                                autocomplete="OFF" required readonly> <span class="required-symbol">*</span><span
                                                                id="edit_error_8"></span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Aadhar Card Number : <input type="text" class="form-control"
                                                                id="edit_aadhar_number" name="edit_aadhar_number"
                                                                autocomplete="OFF" required> <span class="required-symbol">*</span><span
                                                                id="edit_error_6"></span></td>
                                                        <td>Emergency Contact Name 1: <input type="text"
                                                                class="form-control" id="edit_emergency_contact_name"
                                                                name="edit_emergency_contact_name" autocomplete="OFF"
                                                                required> <span class="required-symbol">*</span><span id="edit_error_10"></span></td>

                                                    </tr>
                                                    <tr>
                                                        <td id="num">Emergency Contact Number:
                                                            <div class="cpi-input">
                                                                <div
                                                                    class="input-group mb-3 border rounded country_code">
                                                                    <button
                                                                        class="btn btn-light dropdown-toggle d-flex align-items-center cpi-drop"
                                                                        type="button" data-bs-toggle="dropdown"
                                                                        aria-expanded="false">
                                                                        <span class="me-1"></span>
                                                                    </button>
                                                                    <div class="dropdown-menu w-100">

                                                                        <button type="button" class="dropdown-item"
                                                                            data-cpi-icon="🇮🇳" data-cpi-ext="+91"
                                                                            data-cpi-min-length="10"
                                                                            data-cpi-max-length="10">
                                                                            🇮🇳 India (+91)
                                                                        </button>
                                                                        <button type="button" class="dropdown-item"
                                                                            data-cpi-icon="🇺🇸" data-cpi-ext="+1"
                                                                            data-cpi-min-length="10"
                                                                            data-cpi-max-length="10">
                                                                            🇺🇸 United States (+1)
                                                                        </button>

                                                                        <button type="button" class="dropdown-item"
                                                                            data-cpi-icon="🇳🇵" data-cpi-ext="+977"
                                                                            data-cpi-min-length="8"
                                                                            data-cpi-max-length="8">
                                                                            🇳🇵 Nepal (+977)
                                                                        </button>
                                                                        <button type="button" class="dropdown-item"
                                                                            data-cpi-icon="🇧🇹" data-cpi-ext="+975"
                                                                            data-cpi-min-length="8"
                                                                            data-cpi-max-length="8">
                                                                            🇧🇹 Bhutan (+975)
                                                                        </button>
                                                                        <button type="button" class="dropdown-item"
                                                                            data-cpi-icon="🇧🇩" data-cpi-ext="+880"
                                                                            data-cpi-min-length="11"
                                                                            data-cpi-max-length="11">
                                                                            🇧🇩 Bangladesh (+880)
                                                                        </button>
                                                                        <button type="button" class="dropdown-item"
                                                                            data-cpi-icon="🇦🇪" data-cpi-ext="+971"
                                                                            data-cpi-min-length="10"
                                                                            data-cpi-max-length="10">
                                                                            🇦🇪 Dubai (+971)
                                                                        </button>
                                                                    </div>
                                                                    <span
                                                                        class="input-group-text bg-white text-muted border-0 cpi-ext-txt"></span>
                                                                    <input type="text"
                                                                        class="form-control phone-input flex-shrink-1"
                                                                        style="outline: none;"
                                                                        id="edit_emergency_contact_number"
                                                                        name="edit_emergency_contact_number"
                                                                        placeholder="Emergency Contact Number" required>

                                                                </div>


                                                            </div>
                                                            <span class="required-symbol2">*</span>
                                                            <span id="edit_error_9"></span>


                                                        </td>


                                                        <td>Relationship : <select class="form-select"
                                                                id="edit_relationship" name="edit_relationship"
                                                                aria-label="" autocomplete="off" required="">

                                                                <option value="Father">Father</option>
                                                                <option value="Mother">Mother</option>
                                                                <option value="Brother">Brother</option>
                                                                <option value="Sister">Sister</option>
                                                                <option value="Husband">Husband</option>
                                                                <option value="Wife">Wife</option>
                                                                <option value="Relative">Relative</option>
                                                                <option value="Friends">Friends</option>
                                                                <option value="Others">Others</option>

                                                            </select> <span class="required-symbol4">*</span>
                                                            <span id="edit_error_11"></span>

                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <th class="text-center p-4" colspan="2">Employee Position</th>

                                                    </tr>
                                                    <tr>

                                                        <td>Department : <select class="form-select"
                                                                id="edit_department" name="edit_department"
                                                                aria-label="" autocomplete="off" required="" disabled>


                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_12"></span>
                                                        </td>
                                                        <td>Division : <select class="form-select" id="edit_division"
                                                                name="edit_division" aria-label="" autocomplete="off"
                                                                required="" disabled>

                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_13"></span>
                                                        </td>


                                                    </tr>
                                                    <tr>
                                                        <td>Reference Location :<input type="text" class="form-control"
                                                                id="edit_reference_location"
                                                                name="edit_reference_location" autocomplete="OFF"
                                                                readonly required> <span class="required-symbol">*</span><span id="edit_error_14"></span>
                                                        </td>
                                                        <td>Designation : <select class="form-select"
                                                                id="edit_designation" name="edit_designation"
                                                                aria-label="" autocomplete="off" required="" disabled>


                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error15"></span>
                                                        </td>



                                                    </tr>
                                                    <tr>
                                                        <td>Status of Stay : <select class="form-select"
                                                                id="edit_status_of_stay" name="edit_status_of_stay"
                                                                aria-label="" autocomplete="off" required="">

                                                                <option value="Staff Room">Staff Room</option>
                                                                <option value="Own Stay">Own Stay</option>
                                                                {{-- <option value="Other">Other</option> --}}
                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_16"></span>
                                                        </td>

                                                        <td>Reference : <select class="form-select" id="edit_reference"
                                                                name="edit_reference" aria-label="" autocomplete="off"
                                                                required="">

                                                                <option value="Staff">Staff</option>
                                                                <option value="Agency">Agency</option>
                                                                <option value="Walk In">Walk In</option>
                                                                <option value="Old Staff">Old Staff</option>

                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_17"></span>
                                                        </td>

                                                    </tr>



                                                    <tr>
                                                        <td id="agent_drop_down">Agent : <select class="form-select"
                                                                id="agent" name="agent" autocomplete="off" required="">

                                                            </select><span class="required-symbol">*</span>
                                                            <span id="edit_error_18"></span>
                                                        </td>

                                                        <td id="staff_drop_down">Staff : <select class="form-select"
                                                                id="Staff" name="Staff" aria-label="" autocomplete="off"
                                                                required="">

                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_19"></span>
                                                        </td>

                                                        <td>Level : <select class="form-select" id="level" name="level"
                                                                aria-label="" autocomplete="off" required="">
                                                                <option value="">Select</option>
                                                                <option value="Junior Level">Junior Level</option>
                                                                <option value="Mid Level">Mid Level</option>
                                                                <option value="Senior Level">Senior Level</option>
                                                                <option value="Directors">Directors</option>

                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_Level"></span>
                                                        </td>




                                                    </tr>

                                                    <tr>
                                                        <th class="text-center p-4" style="padding: 10px 0;"
                                                            colspan="2">Salary Details</th>

                                                    </tr>
                                                    <div class="salary_hide_show">
                                                        <tr>
                                                            <td>Basic : <input type="text" class="form-control"
                                                                    id="Basic" name="Basic" autocomplete="OFF"
                                                                    oninput="formated_input(this)" required> <span class="required-symbol">*</span>
                                                                <span id="edit_error_24"></span>
                                                            </td>
                                                            <td>Point : <select class="form-select" id="points"
                                                                    name="points" aria-label="" autocomplete="off"
                                                                    required="">
                                                                    <option value="">Select</option>
                                                                    <option value="1">1</option>
                                                                    <option value="2">2</option>
                                                                    <option value="3">3</option>
                                                                    <option value="4">4</option>
                                                                    <option value="5">5</option>
                                                                    <option value="6">6</option>
                                                                    <option value="7">7</option>
                                                                    <option value="8">8</option>
                                                                    <option value="9">9</option>
                                                                    <option value="10">10</option>
                                                                </select> <span class="required-symbol">*</span>
                                                                <span id="edit_error_25"></span>
                                                            </td>


                                                        </tr>
                                                        <tr>
                                                            <td>Point Value : <input type="text" class="form-control"
                                                                    id="point_values" name="point_values"
                                                                    autocomplete="OFF" oninput="formated_input(this)"
                                                                    readonly>
                                                            </td>
                                                            <td><b>Total Salary :</b> <input type="text"
                                                                    class="form-control" id="total_salary"
                                                                    name="total_salary" autocomplete="OFF"
                                                                    oninput="formated_input(this)" readonly>
                                                            </td>



                                                        </tr>
                                                        <tr>
                                                            <td>ESI :<input type="text" class="form-control"
                                                                    id="edit_esi" name="edit_esi" autocomplete="OFF"
                                                                    oninput="formated_input(this)">
                                                            </td>
                                                            <td>PF Employer Contribution: <input type="text"
                                                                    class="form-control" id="edit_pf" name="edit_pf"
                                                                    autocomplete="OFF" oninput="formated_input(this)">
                                                            </td>


                                                        </tr>
                                                        <tr>
                                                            <td>Bonus : <input type="text" class="form-control"
                                                                    id="bonus" name="bonus" autocomplete="OFF"
                                                                    oninput="formated_input(this)"></td>
                                                            <td>Other Allowance : <input type="text"
                                                                    class="form-control" id="other_allowance"
                                                                    name="other_allowance" autocomplete="OFF"
                                                                    oninput="formated_input(this)">
                                                            </td>


                                                        </tr>
                                                        <tr>
                                                            <td><b>CTC :</b> <input type="text" class="form-control"
                                                                    id="total_ctc" name="total_ctc" autocomplete="OFF"
                                                                    oninput="formated_input(this)" readonly>
                                                            </td>
                                                            <td>Monthly Deduction Employer Contribution : <input
                                                                    type="text" class="form-control"
                                                                    id="monthly_deduction_employeer_contrivutions"
                                                                    name="monthly_deduction_employeer_contrivutions"
                                                                    autocomplete="OFF" oninput="formated_input(this)"
                                                                    readonly>
                                                            </td>


                                                        </tr>
                                                        <tr>
                                                            <td>Monthly Deduction Employee Share: <input type="text"
                                                                    class="form-control"
                                                                    id="monthly_deduction_employeer_share"
                                                                    name="monthly_deduction_employeer_share"
                                                                    autocomplete="OFF" oninput="formated_input(this)"
                                                                    readonly>
                                                            </td>
                                                            <td>Monthly Deduction ESI :<input type="text"
                                                                    class="form-control" id="esi_deduction"
                                                                    name="esi_deduction" autocomplete="OFF"
                                                                    oninput="formated_input(this)"></td>



                                                        </tr>
                                                        <tr>
                                                            <td>Monthly Deduction PT : <input type="text"
                                                                    class="form-control" id="pt_edit_deduction"
                                                                    name="pt_edit_deduction" autocomplete="OFF" oninput="formated_input(
                                                                    this)" readonly></td>

                                                            <td>Monthly Deduction TDS : <input type="text"
                                                                    class="form-control" id="tds_deduction"
                                                                    name="tds_deduction" autocomplete="OFF"
                                                                    oninput="formated_input(this)"></td>






                                                        </tr>
                                                        <tr>
                                                            <td>Other Monthly Deduction : <input type="text"
                                                                    class="form-control" id="other_allowance_deduction"
                                                                    name="other_allowance_deduction" autocomplete="OFF"
                                                                    oninput="formated_input(this)">
                                                            </td>
                                                            <td>Monthly Total Deduction :<input type="text"
                                                                    class="form-control" id="total_monthly_deduction"
                                                                    name="total_monthly_deduction" autocomplete="OFF"
                                                                    oninput="formated_input(this)">
                                                            </td>


                                                        </tr>
                                                        <tr>
                                                            <td><b>Total Payable :</b> <input type="text"
                                                                    class="form-control" id="total_payable_salary"
                                                                    name="total_payable_salary" autocomplete="OFF"
                                                                    readonly oninput="formated_input(this)">
                                                            </td>
                                                        </tr>
                                                        <tr id="pf_uan">
                                                            <td>PF Number :<input type="text" class="form-control"
                                                                    id="pf_Number_morethen_0"
                                                                    name="pf_Number_morethen_0" autocomplete="OFF"></td>
                                                            <td>UAN Number : <input type="text" class="form-control"
                                                                    id="uan_number" name="uan_number"
                                                                    autocomplete="OFF">
                                                            </td>


                                                        </tr>
                                                        {{-- <tr id="employee_condributions">
                                                            <td>Employee Contribution :<input type="text"
                                                                    class="form-control" id="Employee_contribution"
                                                                    name="Employee_contribution" autocomplete="OFF">
                                                            </td>
                                                            <td>Employeer Contribution : <input type="text"
                                                                    class="form-control" id="Employeer_contribution"
                                                                    name="Employeer_contribution" autocomplete="OFF">
                                                            </td>
                                                        </tr> --}}


                                                    </div>
                                                    <tr>
                                                        <th class="text-center p-4" style="padding: 10px 0;"
                                                            colspan="2">Payment Details</th>

                                                    </tr>
                                                    <tr>
                                                        <td>Payment Type : <select class="form-select"
                                                                id="edit_payment_type" name="edit_payment_type"
                                                                aria-label="" autocomplete="off" required="">

                                                                <option value="Bank Transfer">Bank Transfer</option>
                                                                <option value="Cash">Cash</option>

                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_20"></span>
                                                        </td>
                                                        <td id="master_bank_name">Bank Name : <select
                                                                class="form-select" id="edit_bank_name"
                                                                name="edit_bank_name" aria-label="" autocomplete="off"
                                                                required="" style="overflow-y: auto;">
                                                                <option value="">Select Bank</option>

                                                                @foreach ($bank_names as $details)
                                                                <option value="{{ $details->bank_name }}">{{ $details->bank_name }}</option>
                                                                @endforeach

                                                            </select> <span class="required-symbol">*</span>
                                                            <span id="edit_error_21"></span>

                                                    </tr>
                                                    <tr id="master_account_number">
                                                        <td>Account Number : <input type="text" class="form-control"
                                                                id="edit_account_number" name="edit_account_number"
                                                                autocomplete="OFF" required> <span class="required-symbol">*</span> <span
                                                                id="edit_error_22"></span>
                                                        </td>
                                                        <td>IFSC Code : <input type="text" class="form-control"
                                                                id="edit_ifsc_code" name="edit_ifsc_code"
                                                                autocomplete="OFF" required> <span class="required-symbol">*</span> <span
                                                                id="edit_error_27"></span></td>

                                                    </tr>
                                                    <tr id="master_branch_number">
                                                        <td>Branch Name : <input type="text" class="form-control"
                                                                id="edit_branch_name" name="edit_branch_name"
                                                                autocomplete="OFF" readonly required><span class="required-symbol5">*</span><span
                                                                style="color: red; font-size:13px;font-weight:700" id="edit_error_23"></span></td>
                                                        <td>Bank Detail Proof : <div id="upload_bank_details">

                                                            </div>

                                                            <input type="file" class="upload-file-button"
                                                                id="uploadInput" name="uploadInput"
                                                                accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                                                            <input type="hidden" class="form-control"
                                                                id="payment_proof_old_pic" name="payment_proof_old_pic"
                                                                autocomplete="OFF" readonly>
                                                        </td>

                                                    </tr>


                                                </thead>

                                            </table>


                                        </div>

                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary"
                                                id="submit_btn">Submit</button>

                                            <button id="preview_model_close"
                                                class="btn btn-primary custom-maroon-btn">Close</button>


                                        </div>


                                    </div>
                                </form>
                            </div>



                        </div>

                    </div>



                </div>
            </div>



            <div class="modal fade" id="left_staff_employee_details" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Rejoining Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="col-lg-12">

                                <div class="card">
                                    <div class="card-title"></div>

                                    <div class="row ">
                                        <div class="col-md-3">

                                        </div>

                                        <div class="col-md-3 mb-2">
                                            <div class="card-body" id="profile_images_2">
                                                <div id="rejoin_employee_image_update_view_2" class="m-2">
                                                    {{-- <img src="/images/men3.png"> --}}


                                                </div>
                                            </div>


                                        </div>

                                        <div class="col-md-5 mb-2" id="download_emp_details_2">
                                            <div class="card-body" id="profile_content">
                                                <input type="hidden" id="hidden_mobile_number" value="">
                                                <div class="employee-info">
                                                    <p>Employee Code : <span id="rejoin_employee_id"></span></p>
                                                    <p>Name : <span id="rejoin_employee_name"></span></p>
                                                    <p>Designation : <span id="rejoin_employee_designation"></span></p>
                                                    <p>Department : <span id="rejoin_employee_department"></span></p>
                                                    <p>Division : <span id="rejoin_employee_division"></span></p>
                                                </div>

                                            </div>
                                        </div>



                                    </div>
                                </div>
                            </div>



                        </div>


                        <!-- Bordered Tabs -->



                        <div class="card-body">

                            <ul class="nav nav-tabs" id="borderedTab" role="tablist">

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab_rejoin" data-bs-toggle="tab"
                                        data-bs-target="#insert_rejoin_emp_details" type="button" role="tab"
                                        aria-controls="home" aria-selected="true">Rejoin</button>
                                </li>



                            </ul>



                            <div class="tab-content pt-2" id="borderedTabContent">

                                <div class="tab-pane fade show active" id="insert_rejoin_emp_details" role="tabpanel"
                                    aria-labelledby="home-tab_rejoin">

                                    <div class="col-lg-12" id="tcp_table1">
                                        <div class="card">
                                            <div class="card-title"></div>
                                            <div class="card-body" style="overflow-x:auto;">


                                                <form class="row g-3" id="employee_rejoin_details">

                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="hidden" id="hidden_emp_id" name="hidden_emp_id">

                                                    <input type="hidden" id="date_of_birth" name="date_of_birth">
                                                    <input type="hidden" id="gender" name="gender">
                                                    <input type="hidden" id="adhar_number" name="adhar_number">
                                                    <input type="hidden" id="emergency_contact_name1"
                                                        name="emergency_contact_name1">
                                                    <input type="hidden" id="emergency_contact_number1"
                                                        name="emergency_contact_number1">

                                                    {{-- <input type="hidden" id="reference_location"
                                                        name="reference_location">
                                                    <input type="hidden" id="location" name="location">
                                                    <input type="hidden" id="status_of_stay" name="status_of_stay">
                                                    <input type="hidden" id="reference" name="reference">
                                                    <input type="hidden" id="staff" name="staff">

                                                    <input type="hidden" id="basic" name="basic">
                                                    <input type="hidden" id="points" name="points">
                                                    <input type="hidden" id="point_values" name="point_values">
                                                    <input type="hidden" id="total_salary" name="total_salary">
                                                    <input type="hidden" id="ESI" name="ESI">

                                                    <input type="hidden" id="PF" name="PF">
                                                    <input type="hidden" id="bonus" name="bonus">
                                                    <input type="hidden" id="other_allowance" name="other_allowance">
                                                    <input type="hidden" id="total_CTC" name="total_CTC">
                                                    <input type="hidden" id="PF_deduction" name="PF_deduction">
                                                    <input type="hidden" id="ESI_deduction" name="ESI_deduction">
                                                    <input type="hidden" id="TDS" name="TDS">
                                                    <input type="hidden" id="other_allowance_deduction"
                                                        name="other_allowance_deduction">
                                                    <input type="hidden" id="total_deduction" name="total_deduction">


                                                    <input type="hidden" id="total_payable_salary"
                                                        name="total_payable_salary">
                                                    <input type="hidden" id="CTC_deduction" name="CTC_deduction">
                                                    <input type="hidden" id="PF_number" name="PF_number">
                                                    <input type="hidden" id="employee_contribution"
                                                        name="employee_contribution">
                                                    <input type="hidden" id="employeer_contribution"
                                                        name="employeer_contribution">
                                                    <input type="hidden" id="payment_type" name="payment_type">
                                                    <input type="hidden" id="bank_name" name="bank_name">
                                                    <input type="hidden" id="account_number" name="account_number">
                                                    <input type="hidden" id="IFSC_code" name="IFSC_code">

                                                    <input type="hidden" id="branch" name="branch">
                                                    <input type="hidden" id="bank_proof" name="bank_proof">

                                                    <input type="hidden" id="designation_id" name="designation_id">
                                                    <input type="hidden" id="department_id" name="department_id">
                                                    <input type="hidden" id="division_id" name="division_id">
                                                    <input type="hidden" id="location_id" name="location_id">
                                                    <input type="hidden" id="emp_photo" name="emp_photo">
                                                    <input type="hidden" id="full_name" name="full_name">
 --}}


                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-floating">
                                                            <input type="hidden" id="hidden_date_of_join"
                                                                name="hidden_date_of_join">
                                                            <input type="text" class="form-control" id="date_of_join"
                                                                name="date_of_join" placeholder="Date of Join"
                                                                required="" readonly>
                                                            <label for="floatingEmail">Date of Rejoining</label>

                                                            <span id="error_date_of_join"></span>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-3 mb-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" id="employee_rejoin_type"
                                                                name="employee_rejoin_type" onchange="rejoin_type();" aria-label="" autocomplete="off"
                                                                required="">
                                                                <option value="1">New Emp Code</option>
                                                                <option value="0">Old Emp Code</option>
                                                                {{-- <option value="1">New Emp Code</option> --}}
                                                            </select>
                                                            <label for="floatingName">Rejoin Type</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 mb-3" id="hide_old_emp_id">

                                                        <div class="form-floating">
                                                            <input type="text" class="form-control" id="rejoined_old_emp_id"
                                                                name="rejoined_old_emp_id" placeholder="From Date"
                                                                autocomplete="off" required="">
                                                            <label for="Basic">Old Employee ID Number</label>

                                                            {{-- <span id="error_rejoined_emp_id"></span> --}}
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 mb-3" id="hide_new_emp_id">

                                                        <div class="form-floating">
                                                            <input type="text" class="form-control" id="rejoined_emp_id"
                                                                name="rejoined_emp_id" placeholder="From Date"
                                                                autocomplete="off" required="">
                                                            <label for="Basic">New Employee ID Number</label>

                                                            <span id="error_rejoined_emp_id"></span>
                                                        </div>
                                                    </div>



                                                    <div class="col-md-3 mb-3">

                                                        <div class="form-floating">
                                                            <input type="text" class="form-control"
                                                                id="rejoin_employee_mobile_num"
                                                                name="rejoin_employee_mobile_num"
                                                                placeholder="From Date" autocomplete="off" required="">
                                                            <label for="Basic">New Mobile Number</label>

                                                            <span id="error_rejoin_employee_mobile_num"></span>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-floating">


                                                            <div class="textarea-container">
                                                                <textarea class="form-control" placeholder="Remark"
                                                                    rows="4" name="rejoin_remark"
                                                                    id="rejoin_remark"></textarea>

                                                            </div>


                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 mb-3">

                                                        <div class="form-floating">

                                                            <select class="form-select" id="rejoin_hired_by_name"
                                                                name="rejoin_hired_by_name" aria-label=""
                                                                autocomplete="off" required="">

                                                            </select>

                                                            <label for="Basic">Hired By Name</label>

                                                            <span id="error_rejoin_hired_by_name"></span>
                                                        </div>
                                                    </div>


                                                    <div class="col-md-4 mb-3">
                                                        <div class="form-floating">

                                                            <input type="hidden" class="form-control"
                                                                id="rejoin_approved_by" name="rejoin_approved_by"
                                                                placeholder="Date of Join" required="" readonly>


                                                            <span id="error_date_of_join"></span>
                                                        </div>
                                                    </div>



                                                    <div class="text-center">
                                                        <button id="submit_btn" type="submit"
                                                            class="btn btn-primary">Submit</button>
                                                        <button type="reset" onclick="reset_rejoin();"
                                                            class="btn btn-primary">Reset</button>
                                                        <input type="hidden" id="button_reset_rejoin"
                                                            name="edit_reset_id">
                                                    </div>




                                                </form>

                                            </div>
                                        </div>

                                    </div>

                                </div>



                            </div>



                        </div>
                    </div>
                </div>



            </div>
            </div>
            </div>



            <div class="modal fade" id="open_all_previous_salary_history" tabindex="-1"
                aria-labelledby="remark_employee_salary_dataLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="model_emp_details_previous_history">
                        <div class="modal-header">
                            <h5 class="modal-title" id="remark_employee_salary_dataLabel">Salary History :</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="row" id="agent_master_view" method="POST">
                                <input type="hidden" id="view_id" name="view_id">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <div class="textarea-container">
                                            <textarea class="form-control" placeholder="Remark" rows="10"
                                                name="previous_sal_history" id="previous_sal_history" readonly>

                                        </textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>



        </section>

    </main><!-- End #main -->


    @include('layouts.footer');
    <link rel="stylesheet" href="css/jquery.dataTables.min.css">
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.0.272/jspdf.debug.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/priyashpatil/phone-input-by-country@0.0.1/cpi.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
    <script src='assets/vendor/excel_datatable/buttons.html5.min.js'></script>
    <script src='assets/vendor/excel_datatable/dataTables.buttons.min.js'></script>

    <script>
        // alert();
        var data = {};
        data['_token'] = '{{ csrf_token() }}';


        $(document).ready(function() {
            retrive_separation_mode_drop_down();
            $('#staff_drop_down').hide();
            $('#agent_drop_down').hide();

            $('#pf_uan').hide();
            $('#employee_condributions').hide();

            $('#separation_date').hide();
            $('#separation_notic_period').hide();
            // $('#separation_remark').hide();
            $('#exit_details').hide();
            // $('#leaving_date').hide();

            $('#master_bank_name').hide();
            $('#master_account_number').hide();
            $('#master_branch_number').hide();

            $('#salary_hide_show').show();


            $('#active_date_toggle').hide();
            $('#leave_date_toggle').hide();
            $('#from_dates_toggle').hide();
            $('#to_dates_toggle').hide();

            $('#hidden_l1_note').hide();
            $('#hidden_l2_note').hide();

            $('#hide_old_emp_id').hide();
            $('#hide_new_emp_id').show();

            $('#file_attach_hidden').hide();
            $('#display_resignation_attached_file').hide();

            $('#hide_l2_rejection_reason').hide();

            $('#hide_icon').hide();




            $('#pf_info_data').hide();
            $('#pf_update_one').hide();
            $('#uan_update_two').hide();
            $('#employee_contribution_update_three').hide();
            $('#employeer_contribution_update_three').hide();

            $('#pf_update ,#monthly_pf_deduction_update').on('change', function() {
                if (parseInt($(this).val()) > 0) {

                    $('#pf_info_data').hide();
                    $('#pf_update_one').hide();
                    $('#uan_update_two').hide();
                    $('#employee_contribution_update_three').hide();
                    $('#employeer_contribution_update_three').hide();
                } else {
                    $('#pf_info_data').hide();
                    $('#pf_update_one').hide();
                    $('#uan_update_two').hide();
                    $('#employee_contribution_update_three').hide();
                    $('#employeer_contribution_update_three').hide();

                }
            });

            set_text_color_based_on_value();


            document.getElementById('openEmpPhoto').addEventListener('click', function() {

                var modal2 = new bootstrap.Modal(document.getElementById('openEmpPhoto_model'));
                modal2.show();
            });

            document.getElementById('LeftopenEmpPhoto').addEventListener('click', function() {

                var modal2 = new bootstrap.Modal(document.getElementById('Left_openEmpPhoto_model'));
                modal2.show();
            });

            // formatInput();





            // set_text_color_based_on_value('#salary_basic', '#current_salary_basic');
            // set_text_color_based_on_value('#salary_points', '#current_salary_points');
            // set_text_color_based_on_value('#salary_point_values', '#current_salary_point_values');
            // set_text_color_based_on_value('#calculate_total_salary', '#current_calculate_total_salary');
            // set_text_color_based_on_value('#esi_update', '#current_esi_update');
            // set_text_color_based_on_value('#pf_update', '#current_pf_update');
            // set_text_color_based_on_value('#bonus_update', '#current_bonus_update');
            // set_text_color_based_on_value('#other_allowance_update', '#current_other_allowance_update');
            // set_text_color_based_on_value('#calculate_total_ctc', '#current_calculate_total_ctc');





            $("#todate").keypress(function(event) {
                event.preventDefault();
            });
            $("#fromdate").keypress(function(event) {
                event.preventDefault();
            });
            $(function() {
                $("#fromdate").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    // minDate: '-1M',
                    // maxDate: '+1M',
                    onClose: function(dateText) {
                        $(this).valid();
                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[0];
                        $("#hidden_from_dates").val(formattedDate);
                        jQuery("#todate").datepicker("option", "minDate", dateText);
                    }
                });
            });

            // based on fromdate date a
            $(function() {
                $("#todate").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    yearRange: "-0:+2",
                    onClose: function(dateText) {
                        $(this).valid();
                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[0];
                        $("#hidden_to_dates").val(formattedDate);

                    }
                });
            });



            $(function() {
                $("#payable_salary_date").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    onClose: function(dateText) {
                        $(this).valid();

                        if (dateText === "") {
                            var currentDate = new Date();
                            var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
                            $("#hidden_payable_salary_date").val(formattedDate);
                        } else {
                            var parts = dateText.split('-');
                            var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[0];
                            $("#hidden_payable_salary_date").val(formattedDate);
                        }
                    }
                });

                // Disable the datepicker
                $("#payable_salary_date").prop('disabled', true);

                $("#payable_salary_date").datepicker("setDate", new Date());
                var currentDate = new Date();
                var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
                $("#hidden_payable_salary_date").val(formattedDate);
            });



            $(function() {
                $("#leave_date").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    onClose: function(dateText) {
                        $(this).valid();

                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[
                            0];
                        $("#hidden_leave_date").val(formattedDate);
                    }
                });
            });


            $(function() {
                $("#active_date").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    onClose: function(dateText) {
                        $(this).valid();

                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[
                            0];
                        $("#hidden_active_date").val(formattedDate);
                    }
                });
            });

            $("#edit_doj").keypress(function(event) {
                event.preventDefault();
            });

            $(function() {
                $("#edit_doj").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    appendTo: "body",
                    onSelect: function(dateText, inst) {


                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' +
                            parts[0];
                        $("#edit_hidden_date_of_join").val(formattedDate);
                    }
                });
            });




            $("#edit_dob").keypress(function(event) {
                event.preventDefault();
            });

            $(function() {
                $("#edit_dob").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    maxDate: '-15y',
                    yearRange: "-70:-15",
                    onSelect: function(dateText, inst) {


                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' +
                            parts[0];
                        $("#hidden_date_of_birth").val(formattedDate);
                    }
                });
            });

            $("#edit_dob").keypress(function(event) {
                event.preventDefault();
            });

            $(function() {
                $("#edit_dob").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    maxDate: '0',
                    yearRange: "-60:+0",
                    onSelect: function(dateText, inst) {


                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' +
                            parts[0];
                        $("#hidden_date_of_birth").val(formattedDate);
                    }
                });
            });



            function get_months(monthName) {
                var months = {
                    'Jan': '01',
                    'Feb': '02',
                    'Mar': '03',
                    'Apr': '04',
                    'May': '05',
                    'Jun': '06',
                    'Jul': '07',
                    'Aug': '08',
                    'Sep': '09',
                    'Oct': '10',
                    'Nov': '11',
                    'Dec': '12'
                };
                return months[monthName];
            }





            // $(function () {
            //     $("#applicable_salary_date").datepicker({
            //         dateFormat: 'dd-M-yy',
            //         changeMonth: true,
            //         changeYear: true,
            //         minDate: '-4M',
            //         maxDate: '+4M',
            //         yearRange: "-30:+0",
            //         onClose: function (dateText) {
            //             $(this).valid();

            //             if (dateText === "") {
            //                 var currentDate = new Date();
            //                 var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
            //                 $("#hidden_applicable_salary_date").val(formattedDate);
            //             } else {
            //                 var parts = dateText.split('-');
            //                 var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[0];
            //                 $("#hidden_applicable_salary_date").val(formattedDate);
            //             }
            //         }
            //     });

            //     $("#applicable_salary_date").datepicker("setDate", new Date());
            //     var currentDate = new Date();
            //     var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
            //     $("#hidden_applicable_salary_date").val(formattedDate);
            // });





            $(function() {

                var currentDate = new Date();
                // console.log(currentDate);
                var displayDate = $.datepicker.formatDate('M-yy', currentDate);

                var hiddenDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-01';

                $("#applicable_salary_date").val(displayDate);
                $("#hidden_applicable_salary_date").val(hiddenDate);

                // Initialize datepicker
                $("#applicable_salary_date").datepicker({
                    dateFormat: 'M-yy', // Display format as 'Dec-2024'
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+6M',
                    yearRange: "-30:+01",
                    // showButtonPanel: true,

                    onClose: function(dateText, inst) {
                        $(this).valid();

                        var month = inst.selectedMonth + 1; // Months are zero-based
                        var year = inst.selectedYear;

                        // Update the visible field with the selected month and year
                        $(this).val($.datepicker.formatDate('M-yy', new Date(year, month - 1, 1)));

                        // Format the hidden field as 'YYYY-MM-DD'
                        var formattedDate = year + '-' + ('0' + month).slice(-2) + '-01'; // Day set to 14
                        $("#hidden_applicable_salary_date").val(formattedDate);
                    }
                }).focus(function() {
                    $(".ui-datepicker-calendar").hide(); // Hide calendar days to allow only month/year selection
                });
            });





            $(function() {
                $("#approval_date_emp").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    onClose: function(dateText) {
                        $(this).valid();

                        if (dateText === "") {
                            var currentDate = new Date();
                            var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
                            $("#hidden_emp_approval_date").val(formattedDate);
                        } else {
                            var parts = dateText.split('-');
                            var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[0];
                            $("#hidden_emp_approval_date").val(formattedDate);
                        }
                    }
                });


                $("#approval_date_emp").prop('disabled', true);

                $("#approval_date_emp").datepicker("setDate", new Date());
                var currentDate = new Date();
                var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
                $("#hidden_emp_approval_date").val(formattedDate);
            });



            $(function() {
                $("#resignation_date").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    onClose: function(dateText) {
                        $(this).valid();

                        var parts = dateText.split('-');
                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[
                            0];
                        $("#hidden_resignation_date").val(formattedDate);
                    }
                });
            });




            $(function() {
                $("#approved_resignation_date").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    onClose: function(dateText) {
                        $(this).valid();

                        if (dateText === "") {
                            var currentDate = new Date();
                            var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
                            $("#hidden_approved_resignation_date").val(formattedDate);
                        } else {
                            var parts = dateText.split('-');
                            var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' + parts[0];
                            $("#hidden_approved_resignation_date").val(formattedDate);
                        }
                    }
                });

                $("#approved_resignation_date").datepicker("setDate", new Date());
                var currentDate = new Date();
                var formattedDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-' + ('0' + currentDate.getDate()).slice(-2);
                $("#hidden_approved_resignation_date").val(formattedDate);
            });




            function get_months(monthName) {
                var months = {
                    'Jan': '01',
                    'Feb': '02',
                    'Mar': '03',
                    'Apr': '04',
                    'May': '05',
                    'Jun': '06',
                    'Jul': '07',
                    'Aug': '08',
                    'Sep': '09',
                    'Oct': '10',
                    'Nov': '11',
                    'Dec': '12'
                };
                return months[monthName];
            }


            $(function() {
                $("#date_of_join").datepicker({
                    dateFormat: 'dd-M-yy',
                    changeMonth: true,
                    changeYear: true,
                    minDate: '-4M',
                    maxDate: '+4M',
                    yearRange: "-30:+0",
                    onSelect: function(dateText, inst) {
                        $(this).valid();

                        var parts = dateText.split('-');

                        var formattedDate = parts[2] + '-' + get_months(parts[1]) + '-' +
                            parts[0];



                        $("#hidden_date_of_join").val(formattedDate);
                    }
                });
            });




            $('#employee_rejoin_details').validate({
                rules: {
                    date_of_join: "required",
                    rejoined_emp_id: "required",

                    rejoin_employee_mobile_num: {
                        required: true,
                        minlength: 10,
                        phone: true
                    },
                    rejoin_hired_by_name: "required",



                },
                messages: {
                    date_of_join: "This field is required",
                    rejoined_emp_id: "This field is required",

                    rejoin_employee_mobile_num: {
                        required: "This field Required"
                    },
                    rejoin_hired_by_name: "This field is required"

                },
                highlight: function(element) {
                    $(element).addClass('error-border');
                    $(element).removeClass('success-border');
                },
                unhighlight: function(element) {
                    $(element).removeClass('error-border');
                    $(element).addClass('success-border');
                },
                errorPlacement: function(error, element) {
                    if (element.attr("name") == "date_of_join") {
                        error.appendTo('#error_date_of_join');
                    } else if (element.attr("name") == "rejoined_emp_id") {
                        error.appendTo('#error_rejoined_emp_id');
                    } else if (element.attr("name") == "rejoin_employee_mobile_num") {
                        error.appendTo('#error_rejoin_employee_mobile_num');
                    } else if (element.attr("name") == "rejoin_hired_by_name") {
                        error.appendTo('#error_rejoin_hired_by_name');
                    } else {
                        error.insertAfter(element);
                    }
                },

            })




            $.validator.addMethod("phone", function(value) {
                var regex = /^[6-9][0-9]{9}$/;
                return regex.test(value);
            }, "Phone should start with 6, 7, 8, 9");





            $("#rejoin_employee_mobile_num").keydown(function(event) {

                var k = event.which;
                $("#error_rejoin_employee_mobile_num").text('');
                if (k == 8) {
                    return true;
                }
                if ((k >= 48 && k <= 57) || (k >= 96 && k <= 105)) {

                    if ($(this).val().length < 10) {
                        return true;

                    } else {
                        return false;
                    }
                }
                event.preventDefault();

                return false;
            });




            $("#Basic").keydown(function(event) {
                var k = event.which;

                if (k == 8 || (k >= 48 && k <= 57) || (k >= 96 && k <= 105)) {

                    return true;
                } else {

                    event.preventDefault();
                    return false;
                }
            });

            $('#edit_aadhar_number').on('input', function() {
                // $("#projectIDSelectError6").text('');
                var sanitized = $(this).val().replace(/[^0-9]/g, '');
                var formatted = '';
                for (var i = 0; i < sanitized.length; i++) {
                    if (i > 0 && i % 4 === 0) {
                        formatted += ' ';
                    }
                    formatted += sanitized[i];
                }

                if (formatted.length > 14) {
                    formatted = formatted.substring(0, 14);
                }

                $(this).val(formatted);
            });





            $("#rejoined_emp_id").keydown(function(event) {
                var k = event.which;

                if (k == 8) {
                    return true;
                }

                if ((k >= 48 && k <= 57) ||
                    (k >= 65 && k <= 90) ||
                    (k >= 97 && k <= 122)) {

                    if ($(this).val().length < 5) {
                        return true;
                    } else {
                        return false;
                    }
                }

                event.preventDefault();
                return false;
            });


            $("#edit_mobile_number").keydown(function(event) {

                var k = event.which;

                if (k == 8) {
                    return true;
                }
                if ((k >= 48 && k <= 57) || (k >= 96 && k <= 105)) {

                    if ($(this).val().length < 10) {
                        return true;

                    } else {
                        return false;
                    }
                }
                event.preventDefault();

                return false;
            });


            $('#salary_upodate_employee').validate({
                rules: {
                    payable_salary_date: "required",
                    salary_basic: "required",
                    salary_points: "required",
                    applicable_salary_date: "required",
                    salary_approved_name: "required",
                    type_of_increment: "required",
                    // test_score: "required",
                    // employee_salary_history_by_hr: "required",
                    emp_master_remark: "required",
                    new_salary_designation_approval_hr: "required",



                    // approved_by_date_picker: "required"


                },
                messages: {
                    payable_salary_date: "This field is required",
                    salary_basic: "This field is required",
                    salary_points: "This field is required",
                    applicable_salary_date: "This field is required",
                    points: "This field is required",
                    type_of_increment: "This field is required",
                    // test_score: "This field is required",
                    // employee_salary_history_by_hr: "This field is required",
                    emp_master_remark: "This field is required",
                    new_salary_designation_approval_hr: "This field is required"


                },
                highlight: function(element) {
                    $(element).addClass('error-border');
                    $(element).removeClass('success-border');
                },
                unhighlight: function(element) {
                    $(element).removeClass('error-border');
                    $(element).addClass('success-border');
                },
                errorPlacement: function(error, element) {
                    if (element.attr("name") == "payable_salary_date") {
                        error.appendTo('#error_payable_salary_date');
                    } else if (element.attr("name") == "salary_basic") {
                        error.appendTo('#error_salary_basic');
                    } else if (element.attr("name") == "salary_points") {
                        error.appendTo('#error_salary_points');
                    } else if (element.attr("name") == "calculate_total_ctc") {
                        error.appendTo('#error_calculate_total_ctc');
                    } else if (element.attr("name") == "points") {
                        error.appendTo('#point_value_error');
                    } else if (element.attr("name") == "approved_by_date_picker") {
                        error.appendTo('#approacted_by_dates_error');
                    } else if (element.attr("name") == "applicable_salary_date") {
                        error.appendTo('#error_applicable_date');
                    } else if (element.attr("name") == "type_of_increment") {
                        error.appendTo('#error_type_of_increment');
                    }
                    // else if (element.attr("name") == "test_score") {
                    //     error.appendTo('#error_test_score');
                    // } 
                    else if (element.attr("name") == "emp_master_remark") {
                        error.appendTo('#error_emp_master_remark');
                    } else if (element.attr("name") == "new_salary_designation_approval_hr") {
                        error.appendTo('#error_new_salary_designation_approval_hr');
                    } else {
                        error.insertAfter(element);
                    }
                },


            })

            $("#new_salary_g14").keydown(function(event) {

                var k = event.which;


                if ((k < 48 || k > 57) && k !== 8) {

                    event.preventDefault();
                }
            });


            $('#update_employee_leave').validate({
                rules: {
                    leave_from_date: "required",
                    to_date_leave: "required",
                    leave_approved_by: "required",
                    leave_number_of_days: "required",
                    type_of_leave: "required",


                },
                messages: {
                    leave_from_date: "This field is required",
                    to_date_leave: "This field is required",

                    leave_approved_by: "This field is required",
                    leave_number_of_days: "This field is required",
                    type_of_leave: "This field is required"
                },
                highlight: function(element) {
                    $(element).addClass('error-border');
                    $(element).removeClass('success-border');
                },
                unhighlight: function(element) {
                    $(element).removeClass('error-border');
                    $(element).addClass('success-border');
                },
                errorPlacement: function(error, element) {
                    if (element.attr("name") == "leave_from_date") {
                        error.appendTo('#leave_from_date_error');
                    } else if (element.attr("name") == "to_date_leave") {
                        error.appendTo('#leave_to_date_error');
                    } else if (element.attr("name") == "leave_approved_by") {
                        error.appendTo('#error_leave_approved_by');
                    } else if (element.attr("name") == "leave_number_of_days") {
                        error.appendTo('#error_number_of_days');
                    } else if (element.attr("name") == "type_of_leave") {
                        error.appendTo('#type_of_leave_error');
                    } else {
                        error.insertAfter(element);
                    }
                },

            })


            $('#mode_of_separation').change(function() {

                var selectedText = $(this).find('option:selected').text();
                $('#hidden_seperation_mode_value').val(selectedText);

            })

            $('#update_employee_resignation').validate({
                rules: {
                    resignation_date: "required",
                    // resign_text_area: "required",

                    resignation_approver_name: "required",
                    approved_resignation_date: "required",
                    mode_of_separation: "required",
                    leave_date: "required",
                    exit_notic_period: "required",
                    active_date: "required",
                    fromdate: "required",
                    todate: "required",

                    // resign_file_attach: "required",

                    // resign_text_area: {
                    //     required: function() {
                    //         return $('#mode_of_separation').val() == 1;
                    //     }
                    // }


                },
                messages: {
                    resignation_date: "This field is required",
                    // resign_text_area: "This field is required",

                    resignation_approver_name: "This field is required",
                    approved_resignation_date: "This field is required",
                    mode_of_separation: "This field is required",
                    exit_notic_period: "This field is required",
                    leave_date: "This field is required",
                    active_date: "This field is required",
                    fromdate: "This field is required",
                    todate: "This field is required",
                    // resign_file_attach: "This field is required",
                },
                highlight: function(element) {
                    $(element).addClass('error-border');
                    $(element).removeClass('success-border');
                },
                unhighlight: function(element) {
                    $(element).removeClass('error-border');
                    $(element).addClass('success-border');
                },
                errorPlacement: function(error, element) {
                    if (element.attr("name") == "resignation_date") {
                        error.appendTo('#projectIDSelectError03321');
                    }
                    //  else if (element.attr("name") == "resign_text_area") {
                    //     error.appendTo('#projectIDSelectError03322');
                    // } 
                    else if (element.attr("name") == "resignation_approver_name") {
                        error.appendTo('#projectIDSelectError03324');
                    } else if (element.attr("name") == "approved_resignation_date") {
                        error.appendTo('#approved_by_date_resignation01');
                    } else if (element.attr("name") == "mode_of_separation") {
                        error.appendTo('#error_mode_of_separation');
                    } else if (element.attr("name") == "leave_date") {
                        error.appendTo('#projectIDSelectError_leave_date');
                    } else if (element.attr("name") == "exit_notic_period") {
                        error.appendTo('#projectIDSelectError_notic_period');
                    } else if (element.attr("name") == "active_date") {
                        error.appendTo('#projectIDSelectError_active_date');
                    } else if (element.attr("name") == "fromdate") {
                        error.appendTo('#projectIDSelectError_from_dates');
                    } else if (element.attr("name") == "todate") {
                        error.appendTo('#projectIDSelectError_to_dates');
                    } else {
                        error.insertAfter(element);
                    }
                },

            })




            $('#update_employee_remark').validate({
                rules: {
                    emp_update_remark: "required",

                },
                messages: {
                    emp_update_remark: "This field is required",

                },
                highlight: function(element) {
                    $(element).addClass('error-border');
                    $(element).removeClass('success-border');
                },
                unhighlight: function(element) {
                    $(element).removeClass('error-border');
                    $(element).addClass('success-border');
                },
                errorPlacement: function(error, element) {
                    if (element.attr("name") == "emp_update_remark") {
                        error.appendTo('#projectemp_update_remark');
                    } else {
                        error.insertAfter(element);
                    }
                },

            })



            $('#employee_request_to_approval').validate({
                rules: {
                    approval_date_emp: "required",
                    division_approval: "required",

                    designation_approval: "required",
                    department_approval: "required",
                    emp_approve_name: "required",
                    emp_approve_date: "required",
                    // remark_approval:"required"


                },
                messages: {
                    approval_date_emp: "This field is required",
                    division_approval: "This field is required",

                    designation_approval: "This field is required",
                    department_approval: "This field is required",
                    emp_approve_name: "This field is required",
                    emp_approve_date: "This field is required",
                    // remark_approval:"This field is required"

                },
                highlight: function(element) {
                    $(element).addClass('error-border');
                    $(element).removeClass('success-border');
                },
                unhighlight: function(element) {
                    $(element).removeClass('error-border');
                    $(element).addClass('success-border');
                },
                errorPlacement: function(error, element) {
                    if (element.attr("name") == "approval_date_emp") {
                        error.appendTo('#error_1');
                    } else if (element.attr("name") == "division_approval") {
                        error.appendTo('#error_2');
                    } else if (element.attr("name") == "designation_approval") {
                        error.appendTo('#error_3');
                    } else if (element.attr("name") == "department_approval") {
                        error.appendTo('#error_4');
                    } else if (element.attr("name") == "emp_approve_name") {
                        error.appendTo('#error_5');
                    } else if (element.attr("name") == "emp_approve_date") {
                        error.appendTo('#error_6');
                    } else {
                        error.insertAfter(element);
                    }
                },

            })




            $('#hr_tools').validate({
                rules: {
                    employee_photo: {

                        filesize_exact: 10 * 1024 * 1024
                    },
                    edit_employee_id: {
                        required: true,
                    },

                    emp_name: {
                        required: true,
                        diff_name_as_per_aadhar: "#edit_emergency_contact_name",


                    },

                    edit_emergency_contact_name: {
                        required: true,
                        diff_name_emergency_contact_number: "#emp_name",


                    },


                    // emp_name: "required",
                    edit_dob: "required",
                    edit_gender: "required",
                    edit_aadhar_number: {
                        required: true,
                    },
                    edit_mobile_number: {
                        required: true,


                        different_emergence_num: "#edit_emergency_contact_number",
                    },
                    edit_doj: "required",
                    edit_emergency_contact_number: {
                        different_mobile_num: "#edit_mobile_number",
                    },
                    // edit_emergency_contact_name: "required",
                    edit_relationship: "required",
                    edit_department: "required",
                    edit_division: "required",
                    edit_reference_location: "required",
                    edit_designation: "required",
                    edit_status_of_stay: "required",
                    edit_reference: "required",
                    agent: "required",
                    Staff: "required",
                    Basic: "required",
                    points: "required",
                    edit_payment_type: "required",
                    edit_bank_name: "required",
                    edit_account_number: "required",
                    edit_ifsc_code: "required",
                    edit_branch_name: "required",

                    level: "required"
                },

                highlight: function(element) {
                    $(element).addClass('error-border');
                    $(element).removeClass('success-border');


                },
                unhighlight: function(element) {
                    $(element).removeClass('error-border');
                    $(element).addClass('success-border');

                },
                messages: {
                    employee_photo: {

                        filesize_exact: "Image size must be less than 10mb ."
                    },

                    edit_employee_id: {
                        required: "Employee ID is required.",
                    },
                    // emp_name: "Employee name is required.",
                    edit_dob: "Date of birth is required.",
                    edit_gender: "Gender is required.",
                    edit_aadhar_number: {
                        required: "Aadhar number is required.",
                    },
                    edit_mobile_number: {
                        required: "Mobile number is required.",


                        different_emergence_num: "Mobile number & emergency contact number must be Differ.",
                    },
                    edit_doj: "Date of joining is required.",
                    edit_emergency_contact_number: {
                        different_mobile_num: "Emergency contact number & mobile number must be Differ.",
                    },
                    // edit_emergency_contact_name: "",
                    edit_relationship: "Relationship is required.",
                    edit_department: "Department is required.",
                    edit_division: "Division is required.",
                    edit_reference_location: "Reference location is required.",
                    edit_designation: "Designation is required.",
                    edit_status_of_stay: "Status of stay is required.",
                    edit_reference: "Reference is required.",
                    agent: "Agent is required.",
                    Staff: "Staff is required.",
                    Basic: "Basic details are required.",
                    points: "Points are required.",
                    edit_payment_type: "Payment type is required.",
                    edit_bank_name: "Bank name is required.",
                    edit_account_number: "Account number is required.",
                    edit_ifsc_code: "IFSC code is required.",
                    edit_branch_name: "",
                    level: "This Field is required."
                },

                errorPlacement: function(error, element) {
                    if (element.attr("name") == "employee_photo") {
                        error.appendTo('#edit_error_1');
                    } else if (element.attr("name") == "edit_employee_id") {
                        error.appendTo('#edit_error_2');
                    } else if (element.attr("name") == "emp_name") {
                        error.appendTo('#edit_error_3');
                    } else if (element.attr("name") == "edit_dob") {
                        error.appendTo('#edit_error_4');
                    } else if (element.attr("name") == "edit_gender") {
                        error.appendTo('#edit_error_5');
                    } else if (element.attr("name") == "edit_aadhar_number") {
                        error.appendTo('#edit_error_6');
                    } else if (element.attr("name") == "edit_mobile_number") {
                        error.appendTo('#edit_error_7');
                    } else if (element.attr("name") == "edit_doj") {
                        error.appendTo('#edit_error_8');
                    } else if (element.attr("name") == "edit_emergency_contact_number") {
                        error.appendTo('#edit_error_9');
                    } else if (element.attr("name") == "edit_emergency_contact_name") {
                        error.appendTo('#edit_error_10');
                    } else if (element.attr("name") == "edit_relationship") {
                        error.appendTo('#edit_error_11');
                    } else if (element.attr("name") == "edit_department") {
                        error.appendTo('#edit_error_12');
                    } else if (element.attr("name") == "edit_division") {
                        error.appendTo('#edit_error_13');
                    } else if (element.attr("name") == "edit_reference_location") {
                        error.appendTo('#edit_error_14');
                    } else if (element.attr("name") == "edit_designation") {
                        error.appendTo('#edit_error15');
                    } else if (element.attr("name") == "edit_status_of_stay") {
                        error.appendTo('#edit_error_16');
                    } else if (element.attr("name") == "edit_reference") {
                        error.appendTo('#edit_error_17');
                    } else if (element.attr("name") == "agent") {
                        error.appendTo('#edit_error_18');
                    } else if (element.attr("name") == "Staff") {
                        error.appendTo('#edit_error_19');
                    } else if (element.attr("name") == "edit_payment_type") {
                        error.appendTo('#edit_error_20');
                    } else if (element.attr("name") == "edit_bank_name") {
                        error.appendTo('#edit_error_21');
                    } else if (element.attr("name") == "edit_account_number") {
                        error.appendTo('#edit_error_22');
                    } else if (element.attr("name") == "edit_branch_name") {
                        error.appendTo('#edit_error_23');
                    } else if (element.attr("name") == "Basic") {
                        error.appendTo('#edit_error_24');
                    } else if (element.attr("name") == "points") {
                        error.appendTo('#edit_error_25');
                    } else if (element.attr("name") == "uploadInput") {
                        error.appendTo('#edit_error_26');
                    } else if (element.attr("name") == "edit_ifsc_code") {
                        error.appendTo('#edit_error_27');
                    } else if (element.attr("name") == "level") {
                        error.appendTo('#edit_Level');
                    } else {
                        error.insertAfter(element);
                    }
                }
            });



            $.validator.addMethod("different_emergence_num", function(value, element, params) {
                var target = $(params);
                return value !== target.val();
            }, "Mobile Number & Emergency Contact number must be differ.");

            $.validator.addMethod("different_mobile_num", function(value, element, params) {
                var target = $(params);
                return value !== target.val();
            }, "Emergency Contact number should be different.");


            $.validator.addMethod("diff_name_as_per_aadhar", function(value, element, param) {
                const otherValue = $(param).val(); // Get the value of the other field
                return this.optional(element) || value !== otherValue; // Ensure values are not the same
            }, "Full Name & Emergency Contact name must be differ");


            $.validator.addMethod("diff_name_emergency_contact_number", function(value, element, param) {
                const otherValue = $(param).val(); // Get the value of the other field
                return this.optional(element) || value !== otherValue; // Ensure values are not the same
            }, "Emergency Contact name & Full Name must be differ");


            $.validator.addMethod("filesize_exact", function(value, element, param) {
                if (element.files && element.files.length > 0) {
                    return element.files[0].size <= param;
                }
                return true;
            }, $.validator.format("File size must be less than {0} bytes"));


            $('#points').on('change', function() {
                var res = $('#points').val();
                if (res == '') {

                    $('#point_values').val('');
                    $('#total_salary').val('');
                    $('#total_ctc').val('');
                    $('#total_payable_salary').val('');
                    // $('#incremented_value').val('');

                }
            });

            $("#pf_Number_morethen_0,#uan_number").keydown(function(event) {

                var k = event.which;
                if (k == 8) {
                    return true;
                }
                if ((k >= 48 && k <= 57) || // Allow numbers 0-9
                    (k >= 65 && k <= 90) || // Allow uppercase letters A-Z
                    (k >= 97 && k <= 122) || // Allow lowercase letters a-z
                    (k >= 96 && k <= 105)) { // Allow number keypad
                    return true;
                }
                event.preventDefault();
                return false;

            });



            $('#Basic, #points, #edit_pf,#edit_esi,#bonus,#other_allowance,#pf_deduction, #esi_deduction, #tds_deduction, #other_allowance_deduction,#monthly_deduction_employeer_contrivutions,#monthly_deduction_employeer_share')
                .on('input', function() {
                    calculateResult();
                });
            // edit 
            function calculateResult() {
                var basic = parseFloat($('#Basic').val().replace(/,/g, ''));
                var points = parseInt($('#points').val().replace(/,/g, ''));

                // console.log(basic);
                if (!isNaN(basic) && !isNaN(points)) {
                    var result1 = points * 1000;
                    var result2 = basic + (points * 1000);
                    $('#point_values').val(formatWithCommas(result1));
                    $('#total_salary').val(formatWithCommas(result2));

                    var esi = parseFloat($('#edit_esi').val().replace(/,/g, '')) || 0;
                    var pf = parseFloat($('#edit_pf').val().replace(/,/g, '')) || 0;
                    var bonus = parseFloat($('#bonus').val().replace(/,/g, '')) || 0;
                    var other_allowance = parseFloat($('#other_allowance').val().replace(/,/g, '')) || 0;

                    if (pf === '') {
                        $('#monthly_deduction_employeer_contrivutions').val('');
                        $('#monthly_deduction_employeer_share').val('');
                    } else {

                        $('#monthly_deduction_employeer_contrivutions').val(formatWithCommas(pf));
                        $('#monthly_deduction_employeer_share').val(formatWithCommas(pf));
                    }


                    // esi = isNaN(esi) ? 0 : esi;
                    // pf = isNaN(pf) ? 0 : pf;
                    // bonus = isNaN(bonus) ? 0 : bonus;
                    // other_allowance = isNaN(other_allowance) ? 0 : other_allowance;

                    // var tot_sal = parseFloat($('#total_salary').val().replace(/,/g, '')) || 0;
                    var total_ctc = result2 + (esi + pf + bonus + other_allowance);
                    $('#total_ctc').val(formatWithCommas(total_ctc));

                    if (total_ctc > 25000) {
                        $('#pt_edit_deduction').val(200)
                        // $('#pt').show();
                    } else {
                        $('#pt_edit_deduction').val('')
                        // $('#pt').hide();
                    }

                    var monthly_deduction_employeer_contrivutions = parseFloat($('#monthly_deduction_employeer_contrivutions').val().replace(/,/g, ''));
                    var monthly_deduction_employeer_share = parseFloat($('#monthly_deduction_employeer_share').val().replace(/,/g, ''));
                    // var esi2 = parseFloat($('#pf_deduction').val());
                    var pt = parseFloat($('#pt_edit_deduction').val().replace(/,/g, ''));
                    var esi2 = parseFloat($('#esi_deduction').val().replace(/,/g, ''));
                    var bonus2 = parseFloat($('#tds_deduction').val().replace(/,/g, ''));
                    var other_allowance2 = parseFloat($('#other_allowance_deduction').val().replace(/,/g, ''));


                    monthly_deduction_employeer_contrivutions = isNaN(monthly_deduction_employeer_contrivutions) ? 0 : monthly_deduction_employeer_contrivutions;
                    monthly_deduction_employeer_share = isNaN(monthly_deduction_employeer_share) ? 0 : monthly_deduction_employeer_share;
                    esi2 = isNaN(esi2) ? 0 : esi2;
                    pt = isNaN(pt) ? 0 : pt;
                    bonus2 = isNaN(bonus2) ? 0 : bonus2;
                    other_allowance2 = isNaN(other_allowance2) ? 0 : other_allowance2;

                    var total_deduction = monthly_deduction_employeer_contrivutions + monthly_deduction_employeer_share + pt + esi2 + bonus2 + other_allowance2;
                    var total_payable_salary = total_ctc - total_deduction;
                    $('#total_monthly_deduction').val(formatWithCommas(total_deduction.toFixed(2)));
                    $('#total_payable_salary').val(formatWithCommas(total_payable_salary.toFixed(2)));



                }
            }

            $("#Basic,#points,#total_salary,#edit_esi,#edit_pf,#bonus,#other_allowance,#total_ctc,#pf_deduction,#esi_deduction,#tds_deduction,#other_allowance_deduction,#total_monthly_deduction,#Employee_contribution,#Employeer_contribution,#edit_account_number,#monthly_deduction_employeer_contrivutions,#monthly_deduction_employeer_share").keydown(function(event) {
                var k = event.which;

                if (k == 8 || (k >= 48 && k <= 57) || (k >= 96 && k <= 105)) {

                    return true;
                } else {

                    event.preventDefault();
                    return false;
                }
            });


            $('#points').on('change', function() {
                var res = $('#points').val();
                if (res == '') {
                    $('#Basic').val('');
                    $('#point_values').val('');
                    $('#total_salary').val('');
                    $('#total_ctc').val('');

                    $('#total_payable_salary').val('');
                    // $('#monthly_employee_share_update_service').val('');


                }
            });

            $("#pf_Number_morethen_0,#uan_number").keydown(function(event) {

                var k = event.which;
                if (k == 8) {
                    return true;
                }
                if ((k >= 48 && k <= 57) || // Allow numbers 0-9
                    (k >= 65 && k <= 90) || // Allow uppercase letters A-Z
                    (k >= 97 && k <= 122) || // Allow lowercase letters a-z
                    (k >= 96 && k <= 105)) { // Allow number keypad
                    return true;
                }
                event.preventDefault();
                return false;

            });




            // var default_country_code = '';

            // validate_phone_number(default_country_code);


            $('.dropdown-item').click(function() {
                $('#edit_emergency_contact_number').val('');
                var country_code = $(this).data('cpi-ext');

                validate_phone_number(country_code);
            });






            // formatInput();

            get_divison();
            get_designation();
            get_department();

            $("#pageloader").fadeIn();

            load_employee_master_data();

            // $("#pageloader").fadeIn();
            // load_salary();

            // load_employee_resign_details();

            // load_left_staff_salary_history();

            // load_left_staff_separation_data();

            // load_left_Staff_data();
            // load_tab_count();
            approver_name();
            retrive_department_drop_down();
            reset_bank_documents();
            retrive_division_drop_down();

            retrive_designation_drop_down();
            retrive_staff_drop_down();
            retrive_agent_drop_down();
            retrive_hired_by_name_drop_down();


            $('#uploadInput').change(function() {
                // displayImage(this);

                var attachments = $('#uploadInput').val();
                if (attachments == '') {
                    $('#upload_bank_details').html('Not Attached..');
                } else {
                    $('#upload_bank_details').html('Attached..');

                }
            });

            // $('#salary_basic').on('input', function () {
            //     var sanitized = $(this).val().replace(/[^0-9]/g, '');
            //     $(this).val(sanitized);

            // });

        });

        function rejoin_type() {
            var employee_rejoin_type = $('#employee_rejoin_type').val();

            if (employee_rejoin_type == 0) {
                $('#hide_new_emp_id').hide();
                $('#hide_old_emp_id').show();
                var rejoin_employee_name = $('#rejoin_employee_id').html();
                // $('#rejoined_old_emp_id').val(rejoin_employee_name);
                $('#rejoined_old_emp_id').val(rejoin_employee_name).prop('readonly', true);

                var hidden_mobile_number = $('#hidden_mobile_number').val();
                // $('#rejoin_employee_mobile_num').val(hidden_mobile_number);

            } else {
                $('#hide_new_emp_id').show();
                $('#hide_old_emp_id').hide();
            }
        }



        function selectDate() {
            var fDate = $('#fromdate').val();
            if ($('#fromdate').val() == '') {
                $("#projectIDSelectError_from_dates").show();
            } else {
                $("#projectIDSelectError_from_dates").hide();
            }
        }

        function selectToDate() {
            if ($('#todate').val() == '') {
                $("#projectIDSelectError_to_dates").show();
            } else {
                $("#projectIDSelectError_to_dates").hide();
            }
        }




        $('#rejoin_employee_mobile_num').on('keyup', function() {
            var texInputValue = $('#rejoin_employee_mobile_num').val();
            var emp_ids = $('#hidden_emp_id').val();
            var id = '';
            data['emp_id'] = emp_ids;
            data['mobile_number'] = texInputValue;
            if (texInputValue.length > 8) {
                $.ajax({
                    url: 'check_left_emp_mobile_number',
                    type: "POST",
                    data: data,
                    cache: false,
                    success: function(result) {

                        if (result == 1) {
                            $("#error_rejoin_employee_mobile_num").html(
                                '<p style="color:red">User Phone Number Exists </p>');
                            $("#submit_btn").attr("disabled", true);
                        } else {

                            $("#error_rejoin_employee_mobile_num").html('<p style="color:green"></p>');
                            $("#submit_btn").attr("disabled", false);
                        }


                    }
                });
            }
        });

        $('#rejoined_emp_id').on('keyup', function() {
            var texInputValue = $('#rejoined_emp_id').val();
            var id = '';
            data['id'] = id;
            data['emp_id'] = texInputValue;
            if (texInputValue.length > 4) {
                $.ajax({
                    url: 'check_employee_id',
                    type: "POST",
                    data: data,
                    cache: false,
                    success: function(result) {

                        if (result == 1) {
                            $("#error_rejoined_emp_id").html(
                                '<p style="color:red">User Employee ID Exists </p>');
                            $("#submit_btn").attr("disabled", true);
                        } else {

                            $("#error_rejoined_emp_id").html('<p style="color:green"></p>');
                            $("#submit_btn").attr("disabled", false);
                        }


                    }
                });
            }
        });


        $('#edit_mobile_number').on('keyup', function() {
            var texInputValue = $('#edit_mobile_number').val();
            var emp_ids = $('#edit_employee_id').val();
            var mobile_number = $('#edit_mobile_number').val();
            var id = '';
            data['emp_id'] = emp_ids;
            data['mobile_number'] = mobile_number;
            if (texInputValue.length > 8) {
                $.ajax({
                    url: 'check_left_emp_mobile_number',
                    type: "POST",
                    data: data,
                    cache: false,
                    success: function(result) {

                        if (result == 1) {
                            $("#edit_error_7").html(
                                '<p style="color:red">User Phone Number Exists </p>');
                            $("#submit_btn").attr("disabled", true);
                        } else {

                            $("#edit_error_7").html('<p style="color:green"></p>');
                            $("#submit_btn").attr("disabled", false);
                        }


                    }
                });
            }
        });


        $('#edit_aadhar_number').on('keyup', function() {
            var texInputValue = $('#edit_aadhar_number').val();
            var emp_ids = $('#edit_employee_id').val();
            var mobile_number = $('#edit_aadhar_number').val();
            var id = '';
            data['emp_id'] = emp_ids;
            data['aadhar_number'] = mobile_number;
            if (texInputValue.length > 8) {
                $.ajax({
                    url: 'check_left_emp_aadhar_number',
                    type: "POST",
                    data: data,
                    cache: false,
                    success: function(result) {

                        if (result == 1) {
                            $("#edit_error_6").html(
                                '<p style="color:red">Employee Aadhar Number Exists </p>');
                            $("#submit_btn").attr("disabled", true);
                        } else {

                            $("#edit_error_6").html('<p style="color:green"></p>');
                            $("#submit_btn").attr("disabled", false);
                        }


                    }
                });
            }
        });

        $("#pf_number_update,#uan_number_update").keydown(function(event) {

            var k = event.which;
            if (k == 8) {
                return true;
            }
            if ((k >= 48 && k <= 57) || // Allow numbers 0-9
                (k >= 65 && k <= 90) || // Allow uppercase letters A-Z
                (k >= 97 && k <= 122) || // Allow lowercase letters a-z
                (k >= 96 && k <= 105)) { // Allow number keypad
                return true;
            }
            event.preventDefault();
            return false;

        });

        $('#salary_points').on('change', function() {
            var res = $('#salary_points').val();
            if (res == '') {

                $('#salary_point_values').val('');
                $('#calculate_total_salary').val('');
                $('#calculate_total_ctc').val('');
                $('#total_pable_update').val('');
                $('#incremented_value').val('');

            }
        });


        $("#salary_basic, #salary_points, #esi_update, #pf_update, #bonus_update,#other_allowance_update,#monthly_pf_deduction_update,#monthly_esi_deduction_update,#monthly_tds_deduction_update,#monthly_other_deduction_update,#employee_contribution_deduction,#employeer_share_deduction,#edit_emergency_contact_number").keydown(function(event) {
            var k = event.which;

            if (k == 8 || (k >= 48 && k <= 57) || (k >= 96 && k <= 105)) {

                return true;
            } else {

                event.preventDefault();
                return false;
            }
        });

        $("#test_score").keydown(function(event) {
            var k = event.which;
            var allowedKeys = [8, 43, 45, 35, 36, 37, 38, 39, 40, 191]; // 8 = backspace, 43 = +, 45 = -, 35 = #, 36 = $, 37 = %, 38 = &, 39 = ', 40 = (, 191 = /

            if ((k >= 48 && k <= 57) || (k >= 96 && k <= 105) || allowedKeys.includes(k)) {
                return true;
            } else {
                event.preventDefault();
                return false;
            }
        });






        // function formated_input(input) {

        //     let value = input.value.replace(/[^0-9]/g, '');
        //     value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        //     // console.log(value);
        //     input.value = value;
        // }

        function formated_input(input) {
            // Remove all non-numeric characters except for the decimal point
            let value = input.value.replace(/[^0-9.]/g, '');
            // Remove the decimal part if it exists
            value = value.split('.')[0];
            // Add thousand separators
            value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            // Update the input value with the formatted number
            input.value = value;
        }




        $('#salary_basic, #salary_points,#esi_update,#pf_update,#bonus_update,#other_allowance_update,#monthly_pf_deduction_update,#monthly_esi_deduction_update,#monthly_tds_deduction_update,#monthly_other_deduction_update,#employee_contribution_deduction,#employeer_share_deduction')
            .on('change', function() {
                calculateResult();

            });


        function formatWithCommas(num) {
            if (num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }
        }

        // update salary
        function calculateResult() {

            var basic = parseFloat($('#salary_basic').val().replace(/,/g, ''));
            var points = parseInt($('#salary_points').val().replace(/,/g, ''));

            if (!isNaN(basic) && !isNaN(points)) {
                var result1 = points * 1000;
                var result2 = basic + result1;

                // $('#salary_point_values').val(result1);
                // $('#calculate_total_salary').val(result2);

                // Format the values for display with commas
                $('#salary_point_values').val(formatWithCommas(result1));
                $('#calculate_total_salary').val(formatWithCommas(result2));

                // Deduction calculations
                var esi = parseFloat($('#esi_update').val().replace(/,/g, '')) || 0;
                var pf = parseFloat($('#pf_update').val().replace(/,/g, '')) || 0;
                var bonus = parseFloat($('#bonus_update').val().replace(/,/g, '')) || 0;
                var other_allowance = parseFloat($('#other_allowance_update').val().replace(/,/g, '')) || 0;
                if (pf === '') {
                    $('#employee_contribution_deduction').val('');
                    $('#employeer_share_deduction').val('');
                } else {

                    $('#employee_contribution_deduction').val(pf);
                    $('#employeer_share_deduction').val(pf);
                }


                var total_ctc = result2 + esi + pf + bonus + other_allowance;
                $('#calculate_total_ctc').val(formatWithCommas(total_ctc));

                if (total_ctc > 25000) {
                    $('#monthly_pt_deduction_update').val(200)
                    // $('#pt').show();
                } else {
                    $('#monthly_pt_deduction_update').val('')
                    // $('#pt').hide();
                }
                // Deductions
                var employee_contribution_deduction = parseFloat($('#employee_contribution_deduction').val().replace(/,/g, '')) || 0;
                var employeer_share_deduction = parseFloat($('#employeer_share_deduction').val().replace(/,/g, '')) || 0;
                var pt_deduction = parseFloat($('#monthly_pt_deduction_update').val().replace(/,/g, '')) || 0;
                var esi2 = parseFloat($('#monthly_esi_deduction_update').val().replace(/,/g, '')) || 0;
                var bonus2 = parseFloat($('#monthly_tds_deduction_update').val().replace(/,/g, '')) || 0;
                var other_allowance2 = parseFloat($('#monthly_other_deduction_update').val().replace(/,/g, '')) || 0;

                var total_deduction = employee_contribution_deduction + employeer_share_deduction + pt_deduction + esi2 + bonus2 + other_allowance2;
                $('#total_monthly_deduction_update').val(total_deduction);

                var total_payable_salary = total_ctc - total_deduction;
                $('#total_pable_update').val(total_payable_salary);

                var current_calculate_total_ctc = parseFloat($('#current_calculate_total_ctc').val().replace(/,/g, '')) || 0;
                var calculate_total_ctc = parseFloat($('#calculate_total_ctc').val().replace(/,/g, '')) || 0;
                var res = calculate_total_ctc - current_calculate_total_ctc;

                $('#incremented_value').val(formatWithCommas(res)); // Format result with commas
            }
        }



        function compare_all_fields() {
            compare_and_set_color('#salary_basic', '#current_salary_basic');
            compare_and_set_color('#salary_points', '#current_salary_points');
            compare_and_set_color('#salary_point_values', '#current_salary_point_values');
            compare_and_set_color('#calculate_total_salary', '#current_calculate_total_salary');
            compare_and_set_color('#esi_update', '#current_esi_update');
            compare_and_set_color('#pf_update', '#current_pf_update');
            compare_and_set_color('#bonus_update', '#current_bonus_update');
            compare_and_set_color('#other_allowance_update', '#current_other_allowance_update');
            compare_and_set_color('#calculate_total_ctc', '#current_calculate_total_ctc');
        }

        function set_text_color_based_on_value() {

            compare_all_fields();

            const fieldsToWatch = [
                '#salary_basic', '#salary_points', '#salary_point_values',
                '#calculate_total_salary', '#esi_update', '#pf_update',
                '#bonus_update', '#other_allowance_update', '#calculate_total_ctc'
            ];

            fieldsToWatch.forEach(function(selector) {
                $(document).on('input change', selector, function() {
                    compare_all_fields();
                });
            });


        }


        function changeTextColorDesignation() {

            var selectedValue = $('#new_salary_designation_approval_hr').val();

            if (selectedValue != '') {

                $('#new_salary_designation_approval_hr').css('color', 'red');
            } else {

                $('#new_salary_designation_approval_hr').css('color', 'black');
            }
        }

        function changeTextColor() {

            var selectedValue = $('#type_of_increment').val();

            if (selectedValue === "Annual" || selectedValue === "6 Month") {

                $('#type_of_increment').css('color', 'red');
            } else {

                $('#type_of_increment').css('color', 'black');
            }
        }



        function compare_and_set_color(element1, element2) {
            const value1 = $(element1).val();
            // console.log(value1);
            if (value1 === '') {
                $(element1).css('color', 'black');
                return;
            }
            // const parsed_value1 = parseFloat(value1) || 0;
            // const parsed_value2 = parseFloat($(element2).val()) || 0;

            // const parsed_value1 = parseInt($(element1).val().replace(',', ''), 10) || 0;  // Remove commas and parse as integer
            // const parsed_value2 = parseInt($(element2).val().replace(',', ''), 10) || 0;  // Same for the second element
            const parsed_value1 = parseInt($(element1).val().replace(/,/g, ''), 10) || 0; // Remove all commas and parse as integer
            const parsed_value2 = parseInt($(element2).val().replace(/,/g, ''), 10) || 0; // Same for the second element


            if (parsed_value1 === parsed_value2) {
                $(element1).css('color', 'black');
            } else {
                $(element1).css('color', '#000f93');
            }
        }



        function get_divison() {

            $.ajax({
                type: 'post',
                url: "get_all_location_to_dictionary",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#division_approval').empty();

                    var s = '<option value="">select</option>';
                    $('#division_approval').append(s);

                    $.each(arr, function(key, val) {
                        $('#division_approval').append('<option value = "' + val.id + '">' + val
                            .division +
                            '</option>');

                    });

                }
            });

        }

        function get_designation() {

            $.ajax({
                type: 'get',
                url: "get_all_designation_to_dictionary",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#designation_approval').empty();
                    $('#new_salary_designation_approval_hr').empty();
                    $('#current_salary_designation_approval_hr').empty();


                    var s = '<option value="">select</option>';
                    $('#designation_approval').append(s);

                    var s = '<option value="">select</option>';
                    $('#new_salary_designation_approval_hr').append(s);

                    var s = '<option value="">select</option>';
                    $('#current_salary_designation_approval_hr').append(s);


                    $.each(arr, function(key, val) {
                        $('#designation_approval').append('<option value = "' + val.id + '">' + val
                            .designation +
                            '</option>');

                        $('#new_salary_designation_approval_hr').append('<option value = "' + val.id + '">' + val
                            .designation +
                            '</option>');

                        $('#current_salary_designation_approval_hr').append('<option value = "' + val.id + '">' + val
                            .designation +
                            '</option>');



                    });

                }
            });

        }

        function get_department() {

            $.ajax({
                type: 'post',
                url: "get_all_department_to_dictionary",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#department_approval').empty();

                    var s = '<option value="">select</option>';
                    $('#department_approval').append(s);

                    $.each(arr, function(key, val) {

                        $('#department_approval').append('<option value = "' + val.id + '">' + val
                            .department +
                            '</option>');

                    });

                }
            });


        }


        // salary

        $('#salary_upodate_employee').submit(function(e) {
            e.preventDefault();

            if ($('#salary_upodate_employee').valid()) {
                var data = {};


                // $(this).find('input[type="text"]').each(function() {

                //     var currentValue = $(this).val().replace(/,/g, '');
                //     if (currentValue) {

                //         var roundedValue = Math.ceil(parseFloat(currentValue));
                //         $(this).val(roundedValue); // Set the rounded value back
                //     } else {
                //         $(this).val(''); // Clear if empty
                //     }
                // });

                $(this).find('input[type="text"]').each(function() {
                    // Skip the input with the id 'test_score'
                    if ($(this).attr('id') === 'test_score') {
                        return true; // Skip the current iteration and move to the next
                    }

                    var currentValue = $(this).val().replace(/,/g, ''); // Remove commas

                    // If the value is a number, round it up
                    if (currentValue) {
                        var roundedValue = Math.ceil(parseFloat(currentValue));
                        $(this).val(roundedValue); // Set the rounded value back
                    } else {
                        $(this).val(''); // Clear if empty
                    }
                });



                var formData = new FormData(this);
                // console.log(formData);
                var hidden_emp_code4 = $('#hidden_employee_id_salary').val();
                formData.append('hidden_emp_code4', hidden_emp_code4);

                // $("#pageloader").fadeIn();
                data['_token'] = "{{ csrf_token() }}";

                $.ajax({
                    type: 'POST',
                    url: 'store_salary_update',
                    data: formData,
                    contentType: false,
                    processData: false,

                    success: function(result) {
                        var obj = jQuery.parseJSON(result);

                        if (obj == 'Exist') {
                            Swal.fire({
                                position: "top",
                                icon: 'danger',
                                text: 'Data already Exist!',
                            })

                            var approval_date_emp = $('#approval_date_emp').val();
                            var hidden_payable_salary_date = $('#hidden_payable_salary_date').val();

                            reset_employee_request_to_approve();
                            reset_salary();
                            var payable_salary_date = $('#payable_salary_date').val();
                            $('#payable_salary_date').val(approval_date_emp);
                            $('#hidden_payable_salary_date').val(hidden_payable_salary_date);

                            var currentDate = new Date();
                            var displayDate = $.datepicker.formatDate('M-yy', currentDate);
                            var hiddenDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-01';
                            $("#applicable_salary_date").val(displayDate);
                            $("#hidden_applicable_salary_date").val(hiddenDate);

                            // $('#hidden_employee_name').val(full_name);
                            // emp_approve(emp_code);

                            // compare_all_fields();
                        } else {
                            Swal.fire({
                                position: "top",
                                icon: 'success',
                                text: 'Request Successful .',

                            })
                            setTimeout(function() {
                                Swal.close()
                            }, 1000);
                            $(".btn-close").click();
                            reset_salary();
                            load_salary();

                            var approval_date_emp = $('#approval_date_emp').val();
                            var hidden_payable_salary_date = $('#hidden_payable_salary_date').val();
                            $('#payable_salary_date').val(approval_date_emp);
                            $('#hidden_payable_salary_date').val(hidden_payable_salary_date);
                            var currentDate = new Date();
                            var displayDate = $.datepicker.formatDate('M-yy', currentDate);
                            var hiddenDate = currentDate.getFullYear() + '-' + ('0' + (currentDate.getMonth() + 1)).slice(-2) + '-01';
                            $("#applicable_salary_date").val(displayDate);
                            $("#hidden_applicable_salary_date").val(hiddenDate);

                        }
                    },
                })
            }
        })


        function reset_salary_approval() {

            $("#salary_basic").val('');
            $("#salary_points").val('');
            $('#salary_point_values').val('');
            $("#calculate_total_salary").val('');
            $('#pf_update').val('');
            $('#esi_update').val('');
            $("#other_allowance_update").val('');
            $("#calculate_total_ctc").val('');

            // $('#total_pable_update').val('');
            $('#incremented_value').val('');
            $('#type_of_increment').val('');

            // $("#salary_designations").val('');
        }


        $('#mode_of_separation').on('change', function() {

            var mode_of_separation_text = $('#mode_of_separation option:selected').text(); // Get the selected text
            // console.log(mode_of_separation_text);
            if (mode_of_separation_text == 'Active') {

                $('#active_date_toggle').show();
                $('#leave_date_toggle').hide();
                $('#from_dates_toggle').hide();
                $('#to_dates_toggle').hide();
            } else if (mode_of_separation_text == 'Long Leave' || mode_of_separation_text == 'On Notice' || mode_of_separation_text == 'Resigned & Left') {
                $('#from_dates_toggle').show();
                $('#to_dates_toggle').show();
                $('#active_date_toggle').hide();
                $('#leave_date_toggle').hide();
            } else {
                $('#from_dates_toggle').hide();
                $('#from_dates_toggle').hide();
                $('#to_dates_toggle').hide();
                $('#active_date_toggle').hide();
                $('#leave_date_toggle').show();
            }

        });

        // designation 

        $('#update_employee_resignation').submit(function(e) {
            e.preventDefault();
            if ($('#update_employee_resignation').valid()) {

                // // $("#pageloader").fadeIn();
                // // var resignFileAttach = formData.get('resign_file_attach');
                // var data = {};
                // var separation_hidden_emp_code = $('#hidden_employee_id_resignation').val();
                // var hidden_resignation_date = $("#hidden_resignation_date").val();
                // var resign_text_area = $("#resign_text_area").val();
                // var resignation_remark_data = $("#resignation_remark_data").val();
                // var resignation_approved_by = $("#resignation_approved_by").val();
                // var hidden_resignation_approved_by_date = $("#hidden_resignation_approved_by_date").val();
                // var hidden_approved_resignation_date = $("#hidden_approved_resignation_date").val();
                // var resignation_approver_name = $("#resignation_approver_name").val();

                // data['separation_hidden_emp_code'] = separation_hidden_emp_code;
                // data['hidden_resignation_date'] = hidden_resignation_date;
                // data['resignation_remark_data'] = resignation_remark_data;
                // data['hidden_approved_resignation_date'] = hidden_approved_resignation_date;
                // data['resignation_approver_name'] = resignation_approver_name;
                // data['resign_text_area'] = resign_text_area;
                // data['resignation_approved_by'] = resignation_approved_by;
                // data['hidden_resignation_approved_by_date'] = hidden_resignation_approved_by_date;
                // data['separation_mode'] = $("#mode_of_separation").val();
                // // data['exit_notic_period'] = $("#exit_notic_period").val();
                // data['leaving_date'] = $("#hidden_leave_date").val();
                // data['hidden_status_update'] = $("#hidden_status_update").val();
                // data['hidden_seperation_mode_value'] = $("#hidden_seperation_mode_value").val();

                // data['active_date'] = $("#hidden_active_date").val();
                // data['fromdate'] = $("#hidden_from_dates").val();
                // data['todate'] = $("#hidden_to_dates").val();
                // data['resign_file_attach'] = $("#resign_file_attach").val();




                var data = new FormData(); // Create FormData object

                // Get values from the form fields
                var separation_hidden_emp_code = $('#hidden_employee_id_resignation').val();
                var hidden_resignation_date = $("#hidden_resignation_date").val();
                var resign_text_area = $("#resign_text_area").val();
                var resignation_remark_data = $("#resignation_remark_data").val();
                var resignation_approved_by = $("#resignation_approved_by").val();
                var hidden_resignation_approved_by_date = $("#hidden_resignation_approved_by_date").val();
                var hidden_approved_resignation_date = $("#hidden_approved_resignation_date").val();
                var resignation_approver_name = $("#resignation_approver_name").val();

                // Append regular form data to FormData object
                data.append('separation_hidden_emp_code', separation_hidden_emp_code);
                data.append('hidden_resignation_date', hidden_resignation_date);
                data.append('resignation_remark_data', resignation_remark_data);
                data.append('hidden_approved_resignation_date', hidden_approved_resignation_date);
                data.append('resignation_approver_name', resignation_approver_name);
                data.append('resign_text_area', resign_text_area);
                data.append('resignation_approved_by', resignation_approved_by);
                data.append('hidden_resignation_approved_by_date', hidden_resignation_approved_by_date);
                data.append('separation_mode', $("#mode_of_separation").val());
                data.append('leaving_date', $("#hidden_leave_date").val());
                data.append('hidden_status_update', $("#hidden_status_update").val());
                data.append('hidden_seperation_mode_value', $("#hidden_seperation_mode_value").val());
                data.append('active_date', $("#hidden_active_date").val());
                data.append('fromdate', $("#hidden_from_dates").val());
                data.append('todate', $("#hidden_to_dates").val());
                var fileInput = $('#resign_file_attach')[0].files[0];
                if (fileInput) {
                    data.append('resign_file_attach', fileInput); // Append file if it exists
                }

                // $("#pageloader").fadeIn();
                data.append('_token', "{{ csrf_token() }}");

                data['_token'] = "{{ csrf_token() }}";

                $.ajax({
                    type: 'POST',
                    url: 'store_resignation_update',
                    data: data,
                    processData: false, // Don't let jQuery process the data
                    contentType: false,


                    success: function(result) {
                        var obj = jQuery.parseJSON(result);

                        if (obj == 'Exist') {
                            Swal.fire({
                                position: "top",
                                icon: 'danger',
                                text: 'Data already Exist!',
                            })

                            reset_data_resignation();

                        } else {
                            Swal.fire({
                                position: "top",
                                icon: 'success',
                                text: 'Separation Successfully Compleated.',

                            })
                            setTimeout(function() {
                                Swal.close()
                            }, 1000);
                            $(".btn-close").click();
                            // load_tab_count();
                            load_employee_master_data();
                            retrive_on_notice_employees();
                            retrive_long_leave_employees();
                            retrive_other_separated_employee();
                            reset_data_resignation();

                        }
                    },
                })
            }
        })

        function retrive_separation_mode_drop_down() {

            $.ajax({
                type: 'post',
                url: "get_separation_mode_by_id",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);
                    $('#mode_of_separation').empty();
                    var s = '<option value="">select</option>';
                    $('#mode_of_separation').append(s);
                    $.each(arr, function(key, val) {
                        $('#mode_of_separation').append('<option value = "' + val.id + '">' + val.separation_mode + '</option>');

                    });

                }
            });

        }


        function formatDate(dateStr) {
            var dateObj = new Date(dateStr);
            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
            ];
            var day = dateObj.getDate();
            var monthIndex = dateObj.getMonth();
            var year = dateObj.getFullYear();

            if (day < 10) {
                day = '0' + day;
            }

            return day + '-' + monthNames[monthIndex] + '-' + year;
        }

        $('#mode_of_separation').change(function() {

            var selectedText = $(this).find('option:selected').text();

            if (selectedText === "Resignation") {
                $('#separation_date').show();
                $('#separation_notic_period').show();
                // $('#separation_remark').show();
                $('#exit_details').show();
                // $('#leaving_date').show();
            } else {
                $('#separation_date').hide();
                $('#separation_notic_period').hide();
                // $('#separation_remark').hide();
                $('#exit_details').hide();
                // $('#leaving_date').hide();
            }

            // $('.col-md-6').removeClass('col-md-6').addClass('col-md-12');

            $('#resign_file_attach').val('');
            $('#display_resignation_attached_file').html('');
            $('#display_resignation_attached_file').val('');
            $('#display_resignation_attached_file').hide();
            if (selectedText == 'Resigned & Left') {
                // console.log(1);
                $('#file_attach_hidden').show();
                $('#display_resignation_attached_file').show();
                $('#display_resignation_attached_file').append('<span>Resignation Letter</span>');

                $('#date_of_resignation').text('Date of Resignation');
                $('#date_of_leaving').text('Date of Leaving');
                $('#resign_text_area').closest('.col-md-12').removeClass('col-md-12').addClass('col-md-6');
                // $('.col-md-12').removeClass('col-md-12').addClass('col-md-6');
            } else {
                $('#resign_file_attach').val('');

                $('#display_resignation_attached_file').html('');
                $('#display_resignation_attached_file').val('');

                $('#display_resignation_attached_file').hide();
                $('#file_attach_hidden').hide();
                $('#date_of_resignation').text('From Date');
                $('#date_of_leaving').text('To Date');
                $('.col-md-6').removeClass('col-md-6').addClass('col-md-12');
                $('.col-md-12').not($('#resign_text_area').closest('.col-md-12')).removeClass('col-md-6').addClass('col-md-12');
                // $('.col-md-6').removeClass('col-md-6').addClass('col-md-12');
            }
        });


        $('#resign_file_attach').change(function() {
            displayFiles2(this);
            $('#upload_bank_details').html('');
            var attachments = $('#resign_file_attach').val();
            if (attachments == '') {
                $('#display_resignation_attached_file').html('Not Attached..');
            } else {
                $('#display_resignation_attached_file').html('Resignation Letter..');

            }

        });

        function displayFiles2(input) {
            var file = input.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {

                    $('#display_resignation_attached_file').html('<img src="' + e.target.result +
                        '" alt="Resignation Letter Attached.." style="max-width: 100%; max-height: 150px;" >');

                };
                reader.readAsDataURL(file);
            }
        }

        // $('#resign_file_attach').on('change', function(event) {
        //     var file = event.target.files[0];
        //     var fileType = file ? file.type : ''; 
        //     if (file) {
        //         var fileReader = new FileReader(); 
        //         if (fileType.startsWith('image/')) {
        //             fileReader.onload = function(e) {
        //                 $('#display_resignation_attached_file').html('<img src="' + e.target.result + '" alt="Uploaded Image" style="max-width: 100%; max-height: 150px;" />');
        //             };
        //             fileReader.readAsDataURL(file); 
        //         } else {
        //             $('#display_resignation_attached_file').html('<p>Uploaded: ' + file.name + '</p>');
        //         }
        //     } else {
        //         $('#display_resignation_attached_file').html('');
        //     }
        // });

        function displayImage(input) {
            var file = input.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#upload_bank_details').html('<img src="' + e.target.result +
                        '" alt="Attached.." style="max-width: 100%; max-height: 100%;">');

                };
                reader.readAsDataURL(file);
            }
        }



        function reset_data_resignation() {
            $('#resignation_date').val('');
            $('#mode_of_separation').val('');
            $("#hidden_date_resignation").val('');
            $("#hidden_leave_date").val('');
            $("#leave_date").val('');
            $("#exit_notic_period").val('');

            $("#resignation_remark_data").val('');
            $("#resign_text_area").val('');
            $("#resignation_approved_by").val('');

            var id = $('#resign_reset_btn').val();
            $('#separation_date').hide();
            $('#separation_notic_period').hide();
            // $('#separation_remark').hide();
            $('#exit_details').hide();

            $('#from_dates_toggle').hide();
            $('#to_dates_toggle').hide();
            $('#active_date_toggle').hide();
            $('#leave_date_toggle').hide();


            $("#fromdate").val('');
            $("#hidden_from_dates").val('');
            $("#todate").val('');
            $("#hidden_to_dates").val('');
            $("#active_date").val('');
            $("#hidden_active_date").val('');

            // $('#leaving_date').hide();

        }


        function reset_salary() {
            $("#salary_basic").val('');
            $("#salary_points").val('');
            $("#calculate_total_salary").val('');
            $("#calculate_total_ctc").val('');
            $("#type_of_increment").val('');

            $("#salary_point_values").val('');
            $("#incremented_value").val('');
            $("#test_score").val('');
            $("#emp_master_remark").val('');

            $("#esi_update").val('');
            $("#pf_update").val('');
            $("#bonus_update").val('');
            $("#other_allowance_update").val('');
            $("#monthly_pf_deduction_update").val('');
            $("#monthly_esi_deduction_update").val('');
            $("#monthly_tds_deduction_update").val('');
            $("#monthly_other_deduction_update").val('');
            $("#total_monthly_deduction_update").val('');
            $("#total_pable_update").val('');
            $("#ctc_deduction_update").val('');
            $("#pf_number_update").val('');
            $("#uan_number_update").val('');
            $("#employee_contribution_update").val('');
            $("#employeer_contribution_update").val('');

            $('#pf_info_data').hide();
            $('#pf_update_one').hide();
            $('#uan_update_two').hide();
            $('#employee_contribution_update_three').hide();
            $('#employeer_contribution_update_three').hide();
            // $('#applicable_salary_date').val('');


        }


        function reset_employee_request_to_approve() {
            var emp_code = $("#hidden_emp_code1").val();
            emp_approve(emp_code);
        }


        var table;
        // 
        function load_employee_master_data() {
            $('#employee_master_data').DataTable().destroy();
            table = $('#employee_master_data').DataTable({
                // "autoWidth": false,
                "pageLength": 100,
                "scrollX": true,
                "ordering": true,
                "order": [0, 'DESC'],
                "scrollY": "450px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                "ajax": {
                    url: "retrive_employee_master_details", // Ajax request
                    type: "get",
                    data: data,
                },


                "columns": [{
                        "data": "id",
                        "title": "ID",

                    },
                    {
                        "data": "emp_code",
                        "title": "Emp ID",

                    },
                    {
                        "data": "full_name",
                        "title": "Name"
                    },

                    {
                        "data": "mobile_number",
                        "title": "Mobile Number"
                    },

                    {
                        "data": "department",
                        "title": "Dept"
                    },

                    {
                        "data": "division",
                        "title": "Division",


                    },
                    {
                        "data": "reference_location",
                        "title": "Location",


                    },
                    {
                        "data": "designation",
                        "title": "Designation",


                    },
                    {
                        "data": "date_of_join",
                        "title": "DOJ",
                        "className": "no-break",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }


                    },
                    {
                        data: "id",
                        render: function(data, full, row) {
                            var emp_code = row['emp_code'];
                            var emp_photo = row['emp_photo'];
                            var full_name = row['full_name'];
                            var designation = row['designation'];

                            var department = row['department'];
                            var division = row['division'];
                            var marital_status = row['marital_status'];
                            var status_visible = row['status_visible'];


                            var update_separation_status = row['update_separation_status'];
                            var update_on_notice_status = row['update_on_notice_status'];
                            var update_long_leave_status = row['update_long_leave_status'];
                            var update_other_status = row['update_other_status'];
                            var date_of_join = row['date_of_join'];
                            return '<div class="buttons-center">' +
                                '<button id="previous_button" data-bs-toggle="modal" data-bs-target="#ExtralargeModal" onclick="view_history_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\',\'' + update_separation_status + '\',\'' + update_on_notice_status + '\',\'' + update_long_leave_status + '\',\'' + update_other_status + '\')" class="btn btn-primary custom-maroon-btn">History</button> ' +
                                '<button id="reset_btn" data-bs-toggle="modal" data-bs-target="#ExtralargeModal3" onclick="view_update_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\',\'' + date_of_join + '\')" class="btn btn-primary custom-maroon-btn">Update</button>' +

                                (status_visible == 1 ? '' :
                                    '<button id="third_button" data-bs-toggle="modal" data-bs-target="#ExtralargeEdit" onclick="edit_employee_details(\'' + emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                    designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn"><i class="fa fa-edit"></i></button>'
                                ) +

                                '</div>';


                        }
                    }


                ],

                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "orderable": true,
                        "className": "dt-center",
                        "searching": true,
                        "visible": false
                    }, // data alignments  
                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center",
                    }



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#home-tab_active_staff').on('click', function() {
                        setTimeout(function() {
                            table.columns.adjust().draw();
                        }, 300);
                    })



                    // table.on('order.dt search.dt', function () {
                    //     let i = 1;

                    //     table.cells(null, 0, {
                    //         search: 'applied',
                    //         order: 'applied'
                    //     }).every(function (cell) {
                    //         this.data(i++);
                    //     });
                    // }).draw();



                    // setTimeout(function () {
                    //     table.columns.adjust().draw();
                    // }, 300);


                }

            });



            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table.columns.adjust().draw();
                }, 300);
            });


        };


        function view_history_employee_master(emp_code, emp_photo, full_name, designation, department, division, update_separation_status, update_on_notice_status, update_long_leave_status, update_other_status) {
            var data = {};
            data['emp_code'] = emp_code;

            data['_token'] = "{{ csrf_token() }}";


            if (update_separation_status == 0 && update_on_notice_status == 0 && update_long_leave_status == 0 && update_other_status == 0) {

                $('#document-upload-tab-separation-tab11').hide();
            } else {
                $('#document-upload-tab-separation-tab11').show();
            }

            $('#employee_id_history').html(emp_code);
            $('#employee_name_history').html(full_name);
            $('#employee_designation_history').html(designation);
            $('#employee_department_history').html(department);
            $('#employee_division_history').html(division);

            $('#empMsg').html("");
            $('#empMsg').html('Emp Photo:');


            $('#openEmpPhoto').empty();
            $('.emp_photos_model').empty();

            if (emp_photo !== null) {
                $('#openEmpPhoto').append('<img  src="/assets/img/uploads/' + emp_photo + '">');
                $('.emp_photos_model').append('<img  src="/assets/img/uploads/' + emp_photo + '">');
            }


            $.ajax({
                type: 'post',
                url: "retrive_per_history_data",
                data: data,
                success: function(returnData) {

                    var obj = jQuery.parseJSON(returnData);



                    $('.emp_dept_div_desig_data').click();
                    $("#pageloader").fadeIn();
                    load_employee_details(obj.empDetails);
                    $("#pageloader").fadeIn();
                    load_salary(obj.salaryDetails);

                    load_active_staff_separation_data(obj.separationDetails);

                    load_active_staff_remark(obj.remarkDetails);

                    load_active_staff_leave_summary_data(obj.leaveDetails);

                }
            });

        }


        var table_active_1;

        function load_employee_details(empDetails) {

            $('#view_employee_history_data').DataTable().destroy();
            table_active_1 = $('#view_employee_history_data').DataTable({
                data: empDetails,
                dom: 'Blfrtip',
                "scrollY": "280px",
                "ordering": false,
                // "order": [0, 'Desc'],
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,

                "columns": [{
                        "data": "id",
                        "title": "id"
                    },
                    {
                        "data": "emp_code",
                        "title": "Emp Code",
                    },
                    {
                        "data": "date",
                        "title": "Request Date",
                        "render": function(data, type, row) {


                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }

                    },
                    {
                        "data": "division",
                        "title": "Div"
                    },
                    {
                        "data": "department",
                        "title": "Dept"

                    },

                    {
                        "data": "designation",
                        "title": "Desc",

                    },
                    {
                        "data": "remark",
                        "title": "Remark",
                        render: function(data, full, type) {
                            // return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark(\'' + data + '\')"> <i class="fas fa-eye"></i></button>';
                            return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="employee_details_remark(\'' + encodeURIComponent(data) + '\')"> <i class="fas fa-eye"></i></button>';

                        }

                    },
                    {
                        "data": "is_approved",
                        "title": "Result",
                        "render": function(data, type, row) {
                            var approve_data = row['update_approve_status'];
                            if (approve_data === 1) {
                                if (data === 1) {
                                    return '<span style="color:green;">&#10004;</span>';
                                } else {
                                    return '<span style="color:red;">&#10008;</span>';
                                }
                            } else {
                                return '';
                            }
                        }


                    },

                    {
                        "data": "requestby",
                        "title": "Request By",

                    },

                    {
                        "data": "approved_by",
                        "title": "Approver",

                    },
                    {
                        "data": "approved_date",
                        "title": "Decision Date",
                        "render": function(data, type, row) {
                            if (data === null) {
                                return " ";
                            } else {
                                var dateObj = new Date(data);
                                var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                    "Oct", "Nov", "Dec"
                                ];
                                var day = dateObj.getDate();
                                var monthIndex = dateObj.getMonth();
                                var year = dateObj.getFullYear();

                                if (day < 10) {
                                    day = '0' + day;
                                }

                                return day + '-' + monthNames[monthIndex] + '-' + year;
                            }
                        }
                    }

                ],
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Employee_Details_' + formatted_date;
                    },
                    exportOptions: {
                        format: {
                            body: function(data, row, column, node) {
                                const reversedRowIndex = empDetails.length - 1 - row;
                                // console.log(reversedRowIndex);

                                if (column == 6) {
                                    return empDetails[reversedRowIndex] ? empDetails[reversedRowIndex].remark : '';
                                }
                                if (column == 7) {
                                    var approve_data = empDetails[0].update_approve_status;
                                    var is_approved = empDetails[0].is_approved;
                                    if (approve_data == 1) {
                                        return is_approved == 1 ? "✓" : "✖";
                                    } else {
                                        return "";
                                    }
                                }
                                return data;
                            }
                        }
                    }



                }],



                // order: [0, 'ASC'],
                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false

                    },
                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center",
                        "visible": false

                    },

                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },

                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center"
                    },
                     {
                        "width": "5%",
                        "targets": [10],
                        "className": "dt-center"
                    }
                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#home-tab').on('click', function() {
                        setTimeout(function() {
                            table_active_1.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        table_active_1.columns.adjust().draw();
                    }, 300);

                }

            });
            table_active_1.on('order.dt search.dt', function() {
                let i = 1;

                table_active_1.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();

            // var excelButton = table_active_1.buttons(0, null).container().appendTo($('#btn_excel'));
            // excelButton.addClass('export');

            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table_active_1.columns.adjust().draw();
                }, 300);
            });



        };

        function employee_details_remark(data) {
            // console.log(data);
            const decodedData = decodeURIComponent(data);
            var secondModal = new bootstrap.Modal(document.getElementById('modal2'));
            secondModal.show();

            if (decodedData === 'null') {
                // console.log(decodedData);
                $('#remark_employee_details').val('');
            } else {
                $('#remark_employee_details').val(decodedData);

            }
        }

        // var table=''; 

        function formatNumber(num) {
            // Check if num is empty, null, or undefined
            if (num === '' || num === null || num === undefined) {
                return '';
            }
            if (typeof num !== 'number') {
                num = Number(num);
            }

            if (isNaN(num)) return num;
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }



        var table_active_2;

        function load_salary(salaryDetails) {

            $('#view_salary_data').DataTable().destroy();
            table_active_2 = $('#view_salary_data').DataTable({

                // "autoWidth": false,
                data: salaryDetails,
                // "order": [0, 'ASC'],
                "ordering": false,
                "scrollY": "280px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                dom: 'Blfrtip',



                "columns": [{
                        "data": "id",
                        "title": "id"
                    },
                    {
                        "data": "emp_code",
                        "title": "Emp Code"
                    },
                    {
                        "data": "payable_date",
                        "title": "Date",
                        "className": "no-break",
                        // "width": "100px",
                        "render": function(data, type, row) {
                            var dateObj = new Date(data);
                            var day = dateObj.getDate();
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();

                            // var year = dateObj.getFullYear().toString().slice(-2);

                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "old_basic",
                        "title": "Basic",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_points",
                        "title": "Points",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_point_value",
                        "title": "Pnt Value",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_pf",
                        "title": "PF",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_esi",
                        "title": "ESI",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_other_allowance",
                        "title": "Others",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "type_of_increment",
                        "title": "Inc Type",

                    },
                    {
                        "data": "total_salary",
                        "title": "CTC",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "applicable_date",
                        "title": "Effect From",
                        "className": "no-break",
                        // "width": "100px",
                        "render": function(data, type, row) {
                            var dateObj = new Date(data);
                            var day = dateObj.getDate();
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();

                            // var year = dateObj.getFullYear().toString().slice(-2);

                            if (day < 10) {
                                day = '0' + day;
                            }

                            return monthNames[monthIndex] + '-' + year;
                        }
                    },


                    {
                        "data": "is_approved_level_1",
                        "title": "Result",
                        "render": function(data, type, row) {
                            var approve_data = row['update_approve_status_1'];
                            if (approve_data === 0 && data === 0) {
                                return "";
                            } else if (approve_data === 1 && data === 1) {

                                return '<span style="color:green;">&#10004;</span>';
                            } else if (approve_data === 0 && data === 1) {

                                return '<span style="color:green;">&#10004;</span>';
                            } else {

                                return '<span style="color:red;">&#10008;</span>';
                            }


                        }
                    },

                    {
                        "data": "approved_by",
                        "title": "L1"
                    },
                    // {
                    //     "data": "approved_by_date",
                    //     "title": "Decision Date",
                    //     "render": function (data, type, row) {
                    //         if (data === null) {
                    //             return " ";
                    //         } else {
                    //             var dateObj = new Date(data);
                    //             var day = dateObj.getDate();
                    //             var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                    //             var monthIndex = dateObj.getMonth();
                    //             var year = dateObj.getFullYear().toString().slice(-2); // Extract last two digits of the year

                    //             if (day < 10) {
                    //                 day = '0' + day;
                    //             }

                    //             return day + '-' + monthNames[monthIndex] + '-' + year;
                    //         }
                    //     }
                    // },

                    {
                        "data": "is_approved_level_2",
                        "title": "Result",
                        "render": function(data, type, row) {
                            var approve_data = row['update_approve_status_2'];
                            if (approve_data === 0 && data === 0) {
                                return "";
                            } else if (approve_data === 1 && data === 1) {
                                return '<span style="color:green;">&#10004;</span>';
                            } else if (approve_data === 0 && data === 1) {
                                return '<span style="color:green;">&#10004;</span>';
                            } else {
                                return '<span style="color:red;">&#10008;</span>';
                            }


                        }
                    },

                    {
                        "data": "approved_by_2",
                        "title": "L2"
                    },
                    // {
                    //     "data": "approved_by_date_2",
                    //     "title": "Decision Date",
                    //     "render": function (data, type, row) {
                    //         if (data === null) {
                    //             return " ";
                    //         } else {
                    //             var dateObj = new Date(data);
                    //             var day = dateObj.getDate();
                    //             var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                    //             var monthIndex = dateObj.getMonth();
                    //             var year = dateObj.getFullYear().toString().slice(-2); // Extract last two digits of the year

                    //             if (day < 10) {
                    //                 day = '0' + day;
                    //             }

                    //             return day + '-' + monthNames[monthIndex] + '-' + year;
                    //         }
                    //     }
                    // },

                    {
                        "data": "salary_history",
                        "title": "Remark",
                        render: function(data, type, row, meta) {

                            return `<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark('${encodeURIComponent(data).replace(/'/g, '%27').replace(/"/g, '%22')}')"> <i class="fas fa-eye"></i></button>`;

                        }
                    }



                ],
                // buttons: [{
                //     extend: 'excelHtml5',
                //     text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                //     titleAttr: 'Excel',
                //     filename: function () {
                //         var current_date = new Date();
                //         var months = [
                //             "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                //         ];
                //         var formatted_date = current_date.getDate() + '-' +
                //             months[current_date.getMonth()] + '-' +
                //             current_date.getFullYear();
                //         return 'Salary_Details_' + formatted_date;
                //     }
                // }],



                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Salary_Details_' + formatted_date;
                    },
                    exportOptions: {
                        format: {
                            body: function(data, row, column, node) {
                                const reversedRowIndex = salaryDetails.length - 1 - row;
                                if (column == 12) {
                                    var approve_data = salaryDetails[0].update_approve_status_1;
                                    var data = salaryDetails[0].is_approved_level_1;
                                    if (approve_data === 0 && data === 0) {
                                        return "";
                                    } else if (approve_data === 1 && data === 1) {
                                        return "✓";
                                    } else if (approve_data === 0 && data === 1) {
                                        return "✓";
                                    } else {
                                        return "✖";
                                    }
                                }

                                if (column == 14) {
                                    var approve_data = salaryDetails[0].update_approve_status_2;
                                    var data = salaryDetails[0].is_approved_level_2;
                                    if (approve_data === 0 && data === 0) {
                                        return "";
                                    } else if (approve_data === 1 && data === 1) {
                                        return "✓";
                                    } else if (approve_data === 0 && data === 1) {
                                        return "✓";
                                    } else {
                                        return "✖";
                                    }
                                }


                                if (column == 16) {
                                    return salaryDetails[reversedRowIndex] ? salaryDetails[reversedRowIndex].salary_history : '';
                                }

                                return data; // Default case for other columns
                            }
                        }
                    }



                }],



                columnDefs: [

                    {
                        "width": "5%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [10],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [11],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [12],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [13],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [14],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [15],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [16],
                        "className": "dt-center"
                    },
                    // {
                    //     "width": "17%",
                    //     "targets": [17],
                    //     "className": "dt-center"
                    // },
                    // {
                    //     "width": "17%",
                    //     "targets": [18],
                    //     "className": "dt-center"
                    // },

                    // {
                    //     "width": "2%",
                    //     "targets": [12],
                    //     "className": "dt-center"
                    // },
                    // {
                    //     "width": "2%",
                    //     "targets": [13],
                    //     "className": "dt-center"
                    // }


                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#salary-tab').on('click', function() {
                        setTimeout(function() {
                            table_active_2.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        table_active_2.columns.adjust().draw();
                    }, 300);


                }

            });



            table_active_2.on('order.dt search.dt', function() {
                let i = 1;

                table_active_2.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();

            var excelButton = table_active_2.buttons(0, null).container().appendTo($('#btn_excel2'));
            excelButton.addClass('export');

            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table_active_2.columns.adjust().draw();
                }, 300);
            });

        };

        function salary_remark(data) {

            var decodedData = decodeURIComponent(data);

            var secondModal = new bootstrap.Modal(document.getElementById('remark_employee_salary_data'));
            secondModal.show();

            if (decodedData === 'null') {
                // console.log(decodedData);
                $('#history_salary_remark').val('');
            } else {
                $('#history_salary_remark').val(decodedData);

            }

        }

        var seperation_table;

        function load_active_staff_separation_data(separationDetails) {
            $('#view_left_employee_separation_data11').DataTable().destroy();
            seperation_table = $('#view_left_employee_separation_data11').DataTable({

                data: separationDetails,
                "autoWidth": true,
                "ordering": false,
                "scrollX": true,
                "order": [0, 'ASC'],
                "scrollY": "280px",
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,

                "columns": [{
                        "data": "id",
                        "title": "#"
                    },
                    {
                        "data": "approved_by_date",
                        "title": "Separation Date",
                        "render": function(data, type, row) {


                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "seperation_mode_name",
                        "title": "Separation Mode"
                    },
                    {
                        "data": "approved_by",
                        "title": "Approved By"
                    },
                    {
                        "data": "remark",
                        "title": "Remark",
                        render: function(data, full, type) {
                            if (data) {
                                // return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark(\'' + data + '\')"> <i class="fas fa-eye"></i></button>';
                                return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="employee_details_remark(\'' + encodeURIComponent(data) + '\')"> <i class="fas fa-eye"></i></button>';
                            } else {
                                return '';
                            }

                        }

                    },
                    {
                        "data": "rejoin_date",
                        "title": "Rejoin Date"
                    },
                    {
                        "data": "rejoin_emp_code",
                        "title": "Rejoin Emp Code"
                    },
                    {
                        "data": "hired_name",
                        "title": "Hired By"
                    }



                ],

                order: [0, 'ASC'],
                columnDefs: [

                    {
                        "width": "10%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "10%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [7],
                        "className": "dt-center"
                    }


                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#document-upload-tab-separation-tab11').on('click', function() {
                        setTimeout(function() {
                            seperation_table.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        seperation_table.columns.adjust().draw();
                    }, 300);

                }

            });
            seperation_table.on('order.dt search.dt', function() {
                let i = 1;

                seperation_table.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();

        };


        var table_active_4;

        function load_active_staff_remark(remarkDetails) {
            $('#view_remark_history_data').DataTable().destroy();
            table_active_4 = $('#view_remark_history_data').DataTable({

                data: remarkDetails,
                dom: 'Blfrtip',
                "autoWidth": true,
                "ordering": false,
                "scrollX": true,
                "scrollY": "280px",
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                "order": [
                    [0, "ASC"]
                ],

                "columns": [{
                        "data": "id",
                        "title": "SL"
                    },

                    {
                        "data": "approver_name",
                        "title": "By"
                    },
                    {
                        "data": "timestamp",
                        "title": "Date",
                        "render": function(data, type, row) {
                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();
                            if (day < 10) {
                                day = '0' + day;
                            }
                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },

                    {
                        "data": "remark",
                        "title": "Notes",
                    },
                    {
                        "data": "proof_file",
                        render: function(data, type, row) {
                            if (data) {
                                return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="notes_history_file(\'' + encodeURIComponent(data) + '\')"> <i class="fas fa-eye"></i></button>';
                            } else {
                                return '';
                            }
                        },
                        "title": "Attached File",
                    },
                ],

                order: [0, 'ASC'],
                columnDefs: [{
                        "width": "1%",
                        "targets": [0],
                        "className": "dt-center",
                    },
                    {
                        "width": "10%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "8%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "40%", // Set a larger width for the "Notes" column
                        "targets": [3], // "remark" column
                        "className": "dt-center"
                    },
                    {
                        "width": "1%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                ],
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Remark_Details_' + formatted_date;
                    },
                    exportOptions: {
                        // Export only columns 0, 1, and 2
                        columns: [0, 1, 2]
                    }
                }],
                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#history-remark-tab').on('click', function() {
                        setTimeout(function() {
                            table_active_4.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        table_active_4.columns.adjust().draw();
                    }, 300);
                }

            });
            var excelButton = table_active_4.buttons(0, null).container().appendTo($('#btn_excel3'));
            excelButton.addClass('export');

            table_active_4.on('order.dt search.dt', function() {
                let i = 1;

                table_active_4.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();
        };





        function notes_history_file(data) {
            // console.log(data);
            const decodedData = decodeURIComponent(data);
            var secondModal = new bootstrap.Modal(document.getElementById('modal_history_file'));
            secondModal.show();

            $('#noteHistoryFiles').empty();

            if (decodedData === 'null') {
                // console.log(decodedData);

            } else {
                $('#noteHistoryFiles').append('<img  src="/assets/img/uploads/' + decodedData + '">');


            }
        }



        var table_active_leave;

        function load_active_staff_leave_summary_data(leaveDetails) {
            $('#view_leave_history_data').DataTable().destroy();
            table_active_leave = $('#view_leave_history_data').DataTable({

                data: leaveDetails,
                dom: 'Blfrtip',
                "order": [0, 'DESC'],
                "scrollY": "280px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,

                "columns": [{
                        "data": "id",
                        "title": "#"
                    },
                    {
                        "data": "emp_code",
                        "title": "Emp Code"
                    },

                    {
                        "data": "type_of_leave",
                        "title": "Type of Leave"
                    },
                    {
                        "data": "from_date",
                        "title": "From Date",
                        "render": function(data, type, row) {


                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "to_date",
                        "title": "To Date",
                        "render": function(data, type, row) {


                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "number_of_days",
                        "title": "Number of Days",

                    }
                ],
                exportOptions: {
                    // Export only columns 0, 1, and 2
                    columns: [0]
                },

                // order: [0, 'ASC'],
                columnDefs: [

                    {
                        "width": "1%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "15%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "15%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "15%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "15%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "15%",
                        "targets": [5],
                        "className": "dt-center"
                    },




                ],
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Leave_Details_' + formatted_date;
                    }
                }],


                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#history-leave-tab').on('click', function() {
                        setTimeout(function() {
                            table_active_leave.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        table_active_leave.columns.adjust().draw();
                    }, 300);


                }

            });

            var excelButton = table_active_leave.buttons(0, null).container().appendTo($('#btn_excel4'));
            excelButton.addClass('export');


            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table_active_leave.columns.adjust().draw();
                }, 300);
            });
            // table.on('order.dt search.dt', function () {
            //     let i = 1;

            //     table.cells(null, 0, {
            //         search: 'applied',
            //         order: 'applied'
            //     }).every(function (cell) {
            //         this.data(i++);
            //     });
            // }).draw();

        };

        function formatdoj(date_of_join) {

            var dateObj = new Date(date_of_join);
            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
            ];
            var day = dateObj.getDate();
            var monthIndex = dateObj.getMonth();
            var year = dateObj.getFullYear();

            if (day < 10) {
                day = '0' + day;
            }

            return day + '-' + monthNames[monthIndex] + '-' + year;
        }


        function view_update_employee_master(emp_code, emp_photo, full_name, designation, department, division, date_of_join) {
            var data = {};
            data['emp_code'] = emp_code;

            data['_token'] = "{{ csrf_token() }}";
            $('.col-md-6').removeClass('col-md-6').addClass('col-md-12');

            $('#resign_file_attach').val('');
            $('#display_resignation_attached_file').hide();
            $('#display_resignation_attached_file').css('display', 'none');



            $('#new_salary_designation_approval_hr').css('color', 'black');
            $('#type_of_increment').css('color', 'black');

            reset_separation_update();
            reset_data_resignation();

            $('#hidden_emp_code1').val(emp_code);

            $('#employee_id').html(emp_code);
            $('#employee_name').html(full_name);
            $('#employee_designation').html(designation);
            $('#employee_department').html(department);
            $('#employee_division').html(division);

            $('#employee_doj').html(formatdoj(date_of_join));

            $('#employee_code').val(emp_code);

            $('#employee_image_update_view_2').empty();


            $('#employee_image_update_view_2').append('<img height="200px" width="200px" src="/assets/img/uploads/' + emp_photo + '">');


            $('#hidden_employee_id_division').val(emp_code);
            $('#hidden_employee_id_designation').val(emp_code);
            $('#hidden_employee_id_department').val(emp_code);
            $('#hidden_employee_id_salary').val(emp_code);
            $('#hidden_employee_id_resignation').val(emp_code);

            // $("#salary_upodate_employee")[0].reset();
            reset_salary_approval();
            set_text_color_based_on_value();
            $('#hidden_employee_name').val(full_name);
            emp_approve(emp_code);


            $('#display_resignation_attached_file').html('');
            $('#file_attach_hidden').hide();
        }

        function emp_approve(emp_code) {
            data['emp_code'] = emp_code;
            var approval_date_emp = $('#approval_date_emp').val();
            var hidden_emp_approval_date = $('#hidden_emp_approval_date').val();

            var hidden_payable_salary_date = $('#hidden_payable_salary_date').val();
            var payable_salary_date = $('#payable_salary_date').val();

            var hidden_applicable_salary_date = $('#hidden_applicable_salary_date').val();
            var applicable_salary_date = $('#applicable_salary_date').val();



            $("#employee_request_to_approval")[0].reset();
            $('#approval_date_emp').val(approval_date_emp);
            $('#hidden_emp_approval_date').val(hidden_emp_approval_date);


            $('#payable_salary_date').val(payable_salary_date);
            $('#hidden_payable_salary_date').val(hidden_payable_salary_date);


            $('#hidden_applicable_salary_date').val(hidden_applicable_salary_date);
            $('#applicable_salary_date').val(applicable_salary_date);


            data['_token'] = "{{ csrf_token() }}";
            $.ajax({
                type: 'POST',
                url: 'retrive_employee_data_by_id',
                data: data,
                success: function(result) {

                    $('.emp_dept_div_designation_tab').click();
                    var obj = jQuery.parseJSON(result);
                    var no_salary_access = obj.salary_access;
                    // console.log(no_salary_access);

                    $('#hide_icon').hide();
                    var salaryHistoryArray = obj.all_history_data;
                    $('#previous_sal_history').val('');

                    if (salaryHistoryArray && salaryHistoryArray.length > 0) {
                        $('#hide_icon').show();

                        salaryHistoryArray.forEach((item) => {
                            $('#previous_sal_history').val(function(_, existingVal) {
                                return existingVal + (existingVal ? "\n\n" : "") + item.salary_history;
                            });
                        });
                    }



                    $('#hidden_status_update').val('0');
                    if (Array.isArray(no_salary_access) && no_salary_access.length == 0) {
                        $('#hidden_status_update').val('0');
                        $('.sal_param').removeClass("hide_tab");
                        $('#document-upload-tab').text('Seperation');



                    } else if (no_salary_access) {
                        $('.sal_param').addClass("hide_tab");
                        $('#document-upload-tab').text('Status');
                        $('#hidden_status_update').val('1');

                        $('#mode_of_separation option').filter(function() {
                            return $(this).text() === 'Left';
                        }).remove();

                    }

                    $('#hide_l2_rejection_reason').hide();
                    $('#l2_reject_reason').text('');
                    // disapproved L1

                    var disapproved_l1 = obj.l1_disapproved_data;
                    var view_pending = obj.view_pending;
                    if (Array.isArray(disapproved_l1) && disapproved_l1.length > 0 && view_pending.length > 0) {

                        $('#l1_disapproved_row_id').val(obj.l1_disapproved_data[0].id);
                        $('#hr_access_token').val(obj.l1_disapproved_data[0].access_token);
                        $('#salary_basic').val(formatWithCommas(obj.l1_disapproved_data[0].salary_basic));
                        $('#salary_points').val(formatWithCommas(obj.l1_disapproved_data[0].salary_points));
                        $('#salary_point_values').val(formatWithCommas(obj.l1_disapproved_data[0].point_value));
                        $('#type_of_increment').val(obj.l1_disapproved_data[0].type_of_increment);
                        $('#incremented_value').val(formatWithCommas(obj.l1_disapproved_data[0].increment));
                        $('#test_score').val(obj.l1_disapproved_data[0].total_score);
                        $('#emp_master_remark').val(obj.l1_disapproved_data[0].salary_history); // hr history
                        // $('#hr_remark_data').val(obj.l1_disapproved_data[0].notes_hr); // hr note

                        $('#hr_remark_data').val(obj.l1_disapproved_data[0].notes_hr.replace(/\\/g, ''));

                        $('#calculate_total_salary').val(formatWithCommas(obj.l1_disapproved_data[0].total_salary));
                        $('#calculate_total_ctc').val(formatWithCommas(obj.l1_disapproved_data[0].total_CTC));
                        $('#esi_update').val(formatWithCommas(obj.l1_disapproved_data[0].ESI));

                        $('#hidden_payable_salary_date').val(obj.l1_disapproved_data[0].payable_date);
                        var approvedDate = new Date(obj.l1_disapproved_data[0].payable_date);
                        var formattedDate = formatedDate(approvedDate);
                        $('#payable_salary_date').val(formattedDate);
                        $('#new_salary_designation_approval_hr').val(obj.l1_disapproved_data[0].new_designation);


                        var approvedDate = new Date(obj.l1_disapproved_data[0].applicable_date);
                        var formattedApplicableDate = formatDateApplicable(approvedDate, formattedDate);
                        $('#applicable_salary_date').val(formattedApplicableDate);


                        $('#calculate_total_salary').val(formatWithCommas(obj.l1_disapproved_data[0].total_salary));
                        $('#calculate_total_ctc').val(formatWithCommas(obj.l1_disapproved_data[0].total_ctc));
                        $('#esi_update').val(formatWithCommas(obj.l1_disapproved_data[0].esi));

                        $('#pf_update').val(formatWithCommas(obj.l1_disapproved_data[0].pf)); //PF Employer Contribution
                        $('#bonus_update').val(formatWithCommas(obj.l1_disapproved_data[0].bonus)); //Bonus
                        $('#other_allowance_update').val(formatWithCommas(obj.l1_disapproved_data[0].other_allowance)); //Other Allowance

                        $('#employee_contribution_deduction').val(formatWithCommas(obj.l1_disapproved_data[0].employer_contribution_dediction)); //Employer Contribution
                        $('#employeer_share_deduction').val(formatWithCommas(obj.l1_disapproved_data[0].employee_share_dediction)); //Employee Share
                        $('#monthly_esi_deduction_update').val(formatWithCommas(obj.l1_disapproved_data[0].esi_deduction)); //ESI
                        $('#monthly_tds_deduction_update').val(formatWithCommas(obj.l1_disapproved_data[0].tds_deduction)); //TDS
                        $('#monthly_pt_deduction_update').val(formatWithCommas(obj.l1_disapproved_data[0].pt_deduction)); //PT
                        $('#monthly_other_deduction_update').val(formatWithCommas(obj.l1_disapproved_data[0].other_allowance_deduction)); //Other deduction
                        $('#total_monthly_deduction_update').val(formatWithCommas(obj.l1_disapproved_data[0].total_deduction)); //Total Deduction



                        if (obj.l1_disapproved_data[0].notes_l1) {
                            $('#hidden_l1_note').show();
                            $('#note_l1_approver_name').text(obj.l1_disapproved_data[0].approver_name_1);
                            //  $('#l1_notes').text(obj.l1_disapproved_data[0].notes_l1);
                            $('#l1_notes').val(obj.l1_disapproved_data[0].notes_l1.replace(/\\/g, ''));

                        }

                        if (obj.l1_disapproved_data[0].notes_l2) {
                            $('#hidden_l2_note').show();
                            $('#note_l2_approver_name').text(obj.l1_disapproved_data[0].approver_name_2);
                            $('#l2_notes').text(obj.l1_disapproved_data[0].notes_l2);

                        }


                        if (obj.l1_disapproved_data[0].rejection_reason) {
                            $('#hide_l2_rejection_reason').show();
                            $('#l2_reject_reason').text(obj.l1_disapproved_data[0].rejection_reason);
                        }


                    } else {
                        $('#l1_disapproved_row_id').val('');
                        $('#hr_access_token').val('');
                        $('#salary_basic').val('');
                        $('#salary_points').val('');
                        $('#salary_point_values').val('');
                        $('#new_salary_designation_approval_hr').val('');

                        $('#pf_update').val(''); //PF Employer Contribution
                        $('#bonus_update').val(''); //Bonus
                        $('#other_allowance_update').val(''); //Other Allowance

                        $('#employee_contribution_deduction').val(''); //Employer Contribution
                        $('#employeer_share_deduction').val(''); //Employee Share
                        $('#monthly_esi_deduction_update').val(''); //ESI
                        $('#monthly_tds_deduction_update').val(''); //TDS
                        $('#monthly_pt_deduction_update').val(''); //PT
                        $('#monthly_other_deduction_update').val(''); //Other deduction
                        $('#total_monthly_deduction_update').val(''); //Total Deduction

                        $('#calculate_total_salary').val('');
                        $('#calculate_total_ctc').val('');
                        $('#esi_update').val('');
                        $('#hidden_l1_note').hide();
                        $('#hidden_l2_note').hide();
                        $('#hr_remark_data').val('');


                        let currentDate = new Date();
                        // console.log(currentDate);

                        // Format 1: 09-Apr-2025 (DD-MMM-YYYY)
                        let formattedDate1 = currentDate.getDate().toString().padStart(2, '0') + '-' +
                            currentDate.toLocaleString('en-US', {
                                month: 'short'
                            }) + '-' +
                            currentDate.getFullYear();

                        // Format 2: 2025-04-09 (ISO)
                        let formattedDate2 = currentDate.toISOString().split('T')[0];

                        // Determine applicable month/year
                        let targetDate = new Date(currentDate);
                        if (currentDate.getDate() >= 15) {
                            targetDate.setMonth(targetDate.getMonth() + 1);
                        }

                        // Format 4: Apr-2025 (MMM-YYYY)
                        let formattedDate4 = targetDate.toLocaleString('en-US', {
                            month: 'short'
                        }) + '-' + targetDate.getFullYear();

                        // Extract parts for custom YYYY-MM-01 format
                        let applicableYear = targetDate.getFullYear();
                        let applicableMonth = targetDate.getMonth() + 1; // getMonth() is 0-based
                        let hiddenApplicableDate = applicableYear + '-' + ('0' + applicableMonth).slice(-2) + '-01';

                        // Set values
                        $('#hidden_payable_salary_date').val(formattedDate2);
                        $('#payable_salary_date').val(formattedDate1);
                        $('#applicable_salary_date').val(formattedDate4);
                        $('#hidden_applicable_salary_date').val(hiddenApplicableDate);

                    }

                    $('.second_sub_nav').css('display', '');
                    var view_pending = obj.view_pending;
                    if (view_pending.length == 0) {
                        $('.second_sub_nav').css('display', 'none');
                        var view_pending = [];
                        load_salary_pending_hr_l1_l2(view_pending);

                    } else {
                        $('.second_sub_nav').css('display', '');
                        load_salary_pending_hr_l1_l2(obj.view_pending);

                    }



                    // designation
                    $('#current_salary_designation_approval_hr').val(obj.current[0].designation_id);
                    $('#new_salary_designation_approval_hr').val(obj.current[0].designation_id);

                    // employee details
                    $('#division_approval').val(obj.current[0].division_id);
                    $('#designation_approval').val(obj.current[0].designation_id);
                    $('#department_approval').val(obj.current[0].department_id);

                    // salary
                    $('#current_salary_basic').val(formatWithCommas(obj.current[0].basic));
                    $('#current_salary_points').val(formatWithCommas(obj.current[0].points));
                    $('#current_salary_point_values').val(formatWithCommas(obj.current[0].point_values));

                    $('#current_calculate_total_salary').val(formatWithCommas(obj.current[0].total_salary));
                    $('#current_calculate_total_ctc').val(formatWithCommas(obj.current[0].total_CTC));
                    $('#current_esi_update').val(formatWithCommas(obj.current[0].ESI));

                    $('#current_pf_update').val(formatWithCommas(obj.current[0].PF));
                    $('#current_bonus_update').val(formatWithCommas(obj.current[0].bonus));
                    $('#current_other_allowance_update').val(formatWithCommas(obj.current[0].other_allowance));

                    // 
                    $('#current_employee_contribution_deduction').val(formatWithCommas(obj.current[0].employeer_contribution_deduction));
                    $('#current_employeer_share_deduction').val(formatWithCommas(obj.current[0].employee_share));
                    $('#monthly_esi_deduction_update').val(formatWithCommas(obj.current[0].ESI_deduction));
                    $('#monthly_tds_deduction_update').val(formatWithCommas(obj.current[0].TDS));
                    $('#monthly_pt_deduction_update').val(formatWithCommas(obj.current[0].pt_deduction));
                    $('#monthly_other_deduction_update').val(formatWithCommas(obj.current[0].other_allowance_deduction));
                    $('#total_monthly_deduction_update').val(formatWithCommas(obj.current[0].total_deduction));
                    $('#total_pable_update').val(formatWithCommas(obj.current[0].total_payable_salary));
                    $('#pf_number_update').val(obj.current[0].PF_number);
                    $('#uan_number_update').val(obj.current[0].UAN_number);
                    set_text_color_based_on_value();

                    // var remark = obj.remark;

                    // if (Array.isArray(remark) && remark.length > 0) {
                    //     $('#emp_master_remark_history').val(remark[0].remark);
                    // }




                }

            });
        }

        function formatedDate(date) {
            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            var day = date.getDate();
            var monthIndex = date.getMonth();
            var year = date.getFullYear();
            return day + '-' + monthNames[monthIndex] + '-' + year;
        }

        function reset_separation_update() {
            $('#resign_text_area').val('');
            $('#leave_date').val('');
            $('#mode_of_separation').val('');
            $('#emp_update_remark').val('');
            $('#hr_remark_data').val('');
            $("#emp_master_remark").val('');
            $("#test_score").val('');
            $("#resignation_date").val('');
            $("#attach_note_file").val('');
            $("#new_salary_designation_approval_hr").val('');


        }


        function formatDateApplicable(approvedDate, formattedDate) {
            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

            var approvedDateObj = new Date(approvedDate);
            var formattedDateObj = new Date(formattedDate);
            var formattedDay = formattedDateObj.getDate();

            var monthIndex, year;
            if (15 >= formattedDay) {

                monthIndex = approvedDateObj.getMonth();
                year = approvedDateObj.getFullYear();
            } else {

                //approvedDateObj dont add to this month 
                monthIndex = (formattedDateObj.getMonth() + 1) % 12;
                year = formattedDateObj.getFullYear();

                if (monthIndex === 0) {
                    year += 1;
                }
            }

            var formattedMonthYear = monthNames[monthIndex] + '-' + year;

            var formattedDateString = year + '-' + ('0' + (monthIndex + 1)).slice(-2) + '-01';
            $('#hidden_applicable_salary_date').val(formattedDateString); // Store in hidden input field

            return formattedMonthYear;


        }





        $('#employee_request_to_approval').submit(function(e) {
            e.preventDefault();
            if ($('#employee_request_to_approval').valid()) {

                // $("#pageloader").fadeIn();


                var data = {};
                var hidden_emp_code1 = $('#hidden_emp_code1').val();
                var hidden_emp_approval_date = $('#hidden_emp_approval_date').val();

                var division_approval = $('#division_approval').val();
                var designation_approval = $("#designation_approval").val();
                var department_approval = $("#department_approval").val();
                var emp_approve_name = $("#emp_approve_name").val();
                var hidden_emp_approved_by_date = $("#hidden_emp_approved_by_date").val();
                var remark_approval = $("#remark_approval").val();


                data['hidden_emp_code1'] = hidden_emp_code1;
                data['hidden_emp_approval_date'] = hidden_emp_approval_date;
                data['division_approval'] = division_approval;
                data['designation_approval'] = designation_approval;
                data['department_approval'] = department_approval;
                data['emp_approve_name'] = emp_approve_name;
                data['hidden_emp_approved_by_date'] = hidden_emp_approved_by_date;
                data['remark_approval'] = remark_approval;
                // $("#pageloader").fadeIn();


                data['_token'] = "{{ csrf_token() }}";

                $.ajax({
                    type: 'POST',
                    url: 'insert_employee_request_to_approval',
                    data: data,

                    success: function(result) {
                        var obj = jQuery.parseJSON(result);

                        if (obj == 'exist') {
                            Swal.fire({
                                position: "top",
                                icon: 'danger',
                                text: 'Data already Exist!',
                            })
                            // reset_employee_dept();   

                        } else {
                            Swal.fire({
                                position: "top",
                                icon: 'success',
                                text: 'Request Successful.',

                            })
                            setTimeout(function() {
                                Swal.close()
                            }, 2000);
                            reset_employee_dept();

                            $(".btn-close").click();

                            load_employee_details();

                        }
                    },
                })
            }
        })


        function reset_employee_dept() {
            // $('#approval_date_emp').val('')
            $('#division_approval').val('');
            $("#designation_approval").val('');
            $("#department_approval").val('');
            $("#emp_approve_name").val('');
            $("#emp_approve_date").val('');
            $("#remark_approval").val('');
        }



        function reset_rejoin() {
            var id = $("#button_reset_rejoin").val();

            approver_name(id);
        }

        function reset_separation_data() {
            var id = $("#btn_reset_separation_data").val();

            approver_name(id);
        }


        function approver_name(id) {

            $("#btn_reset_separation_data").val(id);
            $("#update_employee_resignation")[0].reset();

            $("#button_reset_rejoin").val(id);
            $("#employee_rejoin_details")[0].reset();


            $.ajax({
                type: 'post',
                url: "retrive_separation_approver_name",
                data: data,
                success: function(res) {

                    var arr = jQuery.parseJSON(res);

                    var first_name = arr[0].first_name;
                    var last_name = arr[0].last_name;
                    var arrovel_name = first_name + ' ' + last_name;


                    $('#resignation_approver_name').val(arrovel_name);
                    $('#rejoin_approved_by').val(arrovel_name);


                }

            });

        }





        // left staff data

        var table2;

        function load_left_Staff_data() {
            $('#employee_separation_data').DataTable().destroy();
            table2 = $('#employee_separation_data').DataTable({
                // "autoWidth": true,
                // "pageLength": 100,
                // order: [0, 'ASC'],
                "pageLength": 100,
                "scrollX": true,
                "order": [0, 'DESC'],
                "scrollY": "450px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,

                "ajax": {
                    url: "retrive_left_staff_details", // Ajax request
                    type: "get",
                    data: data,
                },


                "columns": [{
                        "data": "ids",
                        "title": "ID",

                    },
                    {
                        "data": "emp_code",
                        "title": "Emp ID",

                    },
                    {
                        "data": "full_name",
                        "title": "Name"
                    },

                    {
                        "data": "mobile_number",
                        "title": "Mobile Number"
                    },

                    {
                        "data": "dept_name",
                        "title": "Dept"
                    },

                    {
                        "data": "division_name",
                        "title": "Division",


                    },
                    {
                        "data": "reference_location",
                        "title": "Location",


                    },
                    {
                        "data": "designation_name",
                        "title": "Designation",


                    },
                    {
                        "data": "separation_mode_name",
                        "title": "Separation Mode",
                    },
                    {
                        "data": "date_of_join",
                        "title": "DOJ",
                        "className": "no-break",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }


                    },
                    {
                        data: "id",
                        render: function(data, full, row) {

                            var emp_code = row['emp_code'];
                            var emp_photo = row['emp_photo'];
                            var full_name = row['full_name'];

                            var designation = row['designation_name'];
                            var department = row['dept_name'];
                            var division = row['division_name'];

                            var designation_id = row['designation'];
                            var department_id = row['department'];
                            var division_id = row['division'];
                            var location_id = row['location'];

                            var date_of_birth = row['date_of_birth'];
                            var gender = row['gender'];
                            var adhar_number = row['adhar_number'];
                            var emergency_contact_name1 = row['emergency_contact_name1'];
                            var emergency_contact_number1 = row['emergency_contact_number1'];

                            var reference_location = row['reference_location'];
                            var location = row['location'];
                            var status_of_stay = row['status_of_stay'];
                            var reference = row['reference'];
                            var staff = row['staff'];

                            var basic = row['basic'];
                            var points = row['points'];
                            var point_values = row['point_values'];
                            var total_salary = row['total_salary'];
                            var ESI = row['ESI'];

                            var PF = row['PF'];
                            var bonus = row['bonus'];
                            var other_allowance = row['other_allowance'];
                            var total_CTC = row['total_CTC'];
                            var PF_deduction = row['PF_deduction'];
                            var ESI_deduction = row['ESI_deduction'];
                            var TDS = row['TDS'];
                            var other_allowance_deduction = row['other_allowance_deduction'];
                            var total_deduction = row['total_deduction'];
                            var total_payable_salary = row['total_payable_salary'];

                            var CTC_deduction = row['CTC_deduction'];
                            var PF_number = row['PF_number'];
                            var employee_contribution = row['employee_contribution'];
                            var employeer_contribution = row['employeer_contribution'];

                            var payment_type = row['payment_type'];
                            var bank_name = row['bank_name'];
                            var account_number = row['account_number'];
                            var IFSC_code = row['IFSC_code'];
                            var branch = row['branch'];
                            var bank_proof = row['bank_proof'];
                            var left_employee = row['left_employee'];
                            var mobile_number = row['mobile_number'];

                            if (left_employee == 0) {
                                return '<div class="buttons-center2"><button id="previous_button" data-bs-toggle="modal" data-bs-target="#left_staff_history" onclick="left_staff_history(\'' +
                                    emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' + designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">History</button> ' +
                                    ' <button id="rejoin_btn" data-bs-toggle="modal" data-bs-target="#left_staff_employee_details" onclick="rejoin_left_staff(\'' +
                                    emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' + designation + '\',\'' + department + '\',\'' + division + '\',\'' + location + '\',\'' + mobile_number + '\')" class="btn btn-primary custom-maroon-btn">Rejoin</button></div>';

                            } else if (left_employee == 1) {
                                return '<div class="buttons-center2"><button id="previous_button" data-bs-toggle="modal" data-bs-target="#left_staff_history" onclick="left_staff_history(\'' +
                                    emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' + designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">History</button> ' +
                                    ' <button id="rejoin_btn" data-bs-toggle="modal" data-bs-target="#left_staff_employee_details" onclick="rejoin_left_staff(\'' +
                                    emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' + designation + '\',\'' + department + '\',\'' + division + '\',\'' + location + '\',\'' + mobile_number + '\')" class="btn btn-primary custom-maroon-btn" disabled>Rejoined</button></div>';
                            }



                        }
                    }


                ],
                // order: [0, 'desc'],
                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "1%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "1%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "1%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "3%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "3%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "6%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [9],
                        "orderable": false,
                        "className": "dt-center",
                        "searching": true,
                    },
                    {
                        "width": "12%",
                        "targets": [10],
                        "orderable": false,
                        "className": "dt-center",
                        "searching": true,
                    },




                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();


                    // setTimeout(function () {
                    //     table.columns.adjust().draw();
                    // }, 300);
                    // table.on('order.dt search.dt', function () {
                    //     let i = 1;

                    //     table.cells(null, 0, {
                    //         search: 'applied',
                    //         order: 'applied'
                    //     }).every(function (cell) {
                    //         this.data(i++);
                    //     });
                    // }).draw();

                    $('#left_staff').on('click', function() {
                        setTimeout(function() {
                            table2.columns.adjust().draw();
                        }, 300);
                    })

                }

            });

            // $('#left_staff').on('click', function () {
            //             setTimeout(function () {
            //                 table.columns.adjust().draw();
            //             }, 300);
            //         })

            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table2.columns.adjust().draw();
                }, 300);
            });

        };




        function left_staff_history(emp_code, emp_photo, full_name, designation, department, division) {
            var data = {};
            data['emp_code'] = emp_code;

            data['_token'] = "{{ csrf_token() }}";

            $('#left_employee_id_history').html(emp_code);
            $('#left_employee_name_history').html(full_name);
            $('#left_employee_designation_history').html(designation);
            $('#left_employee_department_history').html(department);
            $('#left_employee_division_history').html(division);


            $('#LeftempMsg').html("");
            $('#LeftempMsg').html('Emp Photo:');
            // $('#left_employee_image_history_view').empty();


            // $('#left_employee_image_history_view').append('<img height="200px" width="200px" src="/assets/img/uploads/' + emp_photo + '">');


            $('#LeftopenEmpPhoto').empty();
            $('.Left_emp_photos_model').empty();

            if (emp_photo !== null) {
                $('#LeftopenEmpPhoto').append('<img  src="/assets/img/uploads/' + emp_photo + '">');
                $('.Left_emp_photos_model').append('<img  src="/assets/img/uploads/' + emp_photo + '">');
            }

            $.ajax({
                type: 'post',
                url: "retrive_per_history_data_Left_Staff",
                data: data,
                success: function(returnData) {

                    var obj = jQuery.parseJSON(returnData);

                    $("#pageloader").fadeIn();
                    load_employee_resign_details(obj.empDetails);
                    $("#pageloader").fadeIn();
                    load_left_staff_salary_history(obj.salaryDetails);

                    load_left_staff_separation_data(obj.separationDetails);


                    load_left_staff_remark(obj.remarkDetails);

                    load_left_staff_leave_summary_data(obj.leaveDetails);



                }
            });

        }


        var table_left_1;

        function load_employee_resign_details(empDetails) {
            $('#view_left_employee_history_data').DataTable().destroy();
            table_left_1 = $('#view_left_employee_history_data').DataTable({
                data: empDetails,
                dom: 'Blfrtip',
                "scrollY": "280px",
                "order": [0, 'DESC'],
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,

                "columns": [{
                        "data": "id",
                        "title": "id"
                    },
                    {
                        "data": "emp_code",
                        "title": "Emp Code"
                    },

                    {
                        "data": "date",
                        "title": "Request Date",
                        "render": function(data, type, row) {


                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }

                    },
                    {
                        "data": "division",
                        "title": "Div"
                    },
                    {
                        "data": "department",
                        "title": "Dept"

                    },

                    {
                        "data": "designation",
                        "title": "Desc",

                    },
                    {
                        "data": "remark",
                        "title": "Remark",
                        render: function(data, full, type) {

                            return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="employee_details_remark_left(\'' + encodeURIComponent(data) + '\')"> <i class="fas fa-eye"></i></button>';

                        }

                    },
                    {
                        "data": "is_approved",
                        "title": "Result",
                        "render": function(data, type, row) {
                            var approve_data = row['update_approve_status'];
                            if (approve_data === 1) {
                                if (data === 1) {
                                    return '<span style="color:green;">&#10004;</span>';
                                } else {
                                    return '<span style="color:red;">&#10008;</span>';
                                }

                            } else {
                                return '';
                            }


                        }

                    },
                    {
                        "data": "approved_by",
                        "title": "Approver",

                    },
                    {
                        "data": "approved_date",
                        "title": "Decision Date",
                        "render": function(data, type, row) {
                            if (data === null) {
                                return " ";
                            } else {
                                var dateObj = new Date(data);
                                var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                    "Oct", "Nov", "Dec"
                                ];
                                var day = dateObj.getDate();
                                var monthIndex = dateObj.getMonth();
                                var year = dateObj.getFullYear();

                                if (day < 10) {
                                    day = '0' + day;
                                }

                                return day + '-' + monthNames[monthIndex] + '-' + year;
                            }
                        }
                    }

                ],
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Employee_Details_' + formatted_date;
                    },
                    exportOptions: {
                        format: {
                            body: function(data, row, column, node) {
                                // if (column == 6) {
                                //     return empDetails[0].remark || '';
                                // }
                                const reversedRowIndex = empDetails.length - 1 - row;
                                // console.log(reversedRowIndex);

                                if (column == 6) {
                                    return empDetails[reversedRowIndex] ? empDetails[reversedRowIndex].remark : '';
                                }





                                if (column == 7) {
                                    var approve_data = empDetails[0].update_approve_status;
                                    var is_approved = empDetails[0].is_approved;
                                    if (approve_data == 1) {
                                        return is_approved == 1 ? "✓" : "✖";
                                    } else {
                                        return "";
                                    }
                                }
                                return data;
                            }
                        }
                    }



                }],


                // order: [0, 'ASC'],
                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false


                    },

                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center",
                        "visible": false
                    },

                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center"
                    }



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#home-tab_left_staff_emp_details').on('click', function() {
                        setTimeout(function() {
                            table_left_1.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        table_left_1.columns.adjust().draw();
                    }, 300);

                }



            });



            table_left_1.on('order.dt search.dt', function() {
                let i = 1;

                table_left_1.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();
            var excelButton = table_left_1.buttons(0, null).container().appendTo($('#btn_excel_left'));
            excelButton.addClass('export');

            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table_left_1.columns.adjust().draw();
                }, 300);
            });

        };

        function employee_details_remark_left(data) {

            const decodedData = decodeURIComponent(data);
            var secondModal = new bootstrap.Modal(document.getElementById('modal2_left'));
            secondModal.show();
            // $('#remark_employee_details_left').val(decodedData);

            if (decodedData === 'null') {
                // console.log(decodedData);
                $('#remark_employee_details_left').val('');
            } else {
                $('#remark_employee_details_left').val(decodedData);

            }

        }


        var table_left_salary;

        function load_left_staff_salary_history(salaryDetails) {
            $('#view_left_employee_salary_data').DataTable().destroy();
            table_left_salary = $('#view_left_employee_salary_data').DataTable({

                dom: 'Blfrtip',
                "order": [0, 'ASC'],
                "scrollY": "280px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,

                // "autoWidth": false,
                data: salaryDetails,


                "columns": [{
                        "data": "id",
                        "title": "id",

                    },
                    {
                        "data": "emp_code",
                        "title": "Emp Code"
                    },
                    {
                        "data": "payable_date",
                        "title": "Date",
                        "className": "no-break",
                        // "width": "100px",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var day = dateObj.getDate();
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear().toString().slice(-2);

                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "old_basic",
                        "title": "Basic",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_points",
                        "title": "Points",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_point_value",
                        "title": "Pnt Value",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_pf",
                        "title": "PF",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_esi",
                        "title": "ESI",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "old_other_allowance",
                        "title": "Others",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "type_of_increment",
                        "title": "Inc Type"
                    },
                    {
                        "data": "total_salary",
                        "title": "CTC",
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        "data": "applicable_date",
                        "title": "Effect From",
                        "className": "no-break",
                        // "width": "100px",
                        "render": function(data, type, row) {
                            var dateObj = new Date(data);
                            var day = dateObj.getDate();
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();

                            // var year = dateObj.getFullYear().toString().slice(-2);

                            if (day < 10) {
                                day = '0' + day;
                            }

                            return monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "is_approved_level_1",
                        "title": "Result",
                        "render": function(data, type, row) {
                            var approve_data = row['update_approve_status_1'];
                            if (approve_data === 0 && data === 0) {
                                return "";
                            } else if (approve_data === 1 && data === 1) {

                                return '<span style="color:green;">&#10004;</span>';
                            } else if (approve_data === 0 && data === 1) {

                                return '<span style="color:green;">&#10004;</span>';
                            } else {

                                return '<span style="color:red;">&#10008;</span>';
                            }


                        }
                    },
                    {
                        "data": "approved_by",
                        "title": "L1"
                    },

                    // {
                    //     "data": "approved_by_date",
                    //     "title": "Decision Date",
                    //     "render": function (data, type, row) {
                    //         if (data === null) {
                    //             return " ";
                    //         } else {
                    //             var dateObj = new Date(data);
                    //             var day = dateObj.getDate();
                    //             var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                    //             var monthIndex = dateObj.getMonth();
                    //             var year = dateObj.getFullYear().toString().slice(-2);

                    //             if (day < 10) {
                    //                 day = '0' + day;
                    //             }

                    //             return day + '-' + monthNames[monthIndex] + '-' + year;
                    //         }
                    //     }
                    // },

                    {
                        "data": "is_approved_level_2",
                        "title": "Result",
                        "render": function(data, type, row) {
                            var approve_data = row['update_approve_status_2'];
                            if (approve_data === 0 && data === 0) {
                                return "";
                            } else if (approve_data === 1 && data === 1) {
                                return '<span style="color:green;">&#10004;</span>';
                            } else if (approve_data === 0 && data === 1) {
                                return '<span style="color:green;">&#10004;</span>';
                            } else {
                                return '<span style="color:red;">&#10008;</span>';
                            }


                        }
                    },

                    {
                        "data": "approved_by_2",
                        "title": "L2"
                    },

                    // {
                    //     "data": "approved_by_date_2",
                    //     "title": "Decision Date",
                    //     "render": function (data, type, row) {
                    //         if (data === null) {
                    //             return " ";
                    //         } else {
                    //             var dateObj = new Date(data);
                    //             var day = dateObj.getDate();
                    //             var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                    //             var monthIndex = dateObj.getMonth();
                    //             var year = dateObj.getFullYear().toString().slice(-2);

                    //             if (day < 10) {
                    //                 day = '0' + day;
                    //             }

                    //             return day + '-' + monthNames[monthIndex] + '-' + year;
                    //         }
                    //     }
                    // },
                    {
                        "data": "salary_history",
                        "title": "Remark",
                        render: function(data, type, row, meta) {

                            return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark_left(\'' + encodeURIComponent(data).replace(/'/g, '%27').replace(/"/g, '%22') + '\')"> <i class="fas fa-eye"></i></button>';


                        }


                    },




                ],

                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Salary_Details_' + formatted_date;
                    },
                    exportOptions: {
                        format: {
                            body: function(data, row, column, node) {
                                const reversedRowIndex = salaryDetails.length - 1 - row;
                                if (column == 12) {
                                    var approve_data = salaryDetails[0].update_approve_status_1;
                                    var data = salaryDetails[0].is_approved_level_1;
                                    if (approve_data === 0 && data === 0) {
                                        return "";
                                    } else if (approve_data === 1 && data === 1) {
                                        return "✓";
                                    } else if (approve_data === 0 && data === 1) {
                                        return "✓";
                                    } else {
                                        return "✖";
                                    }
                                }

                                if (column == 14) {
                                    var approve_data = salaryDetails[0].update_approve_status_2;
                                    var data = salaryDetails[0].is_approved_level_2;
                                    if (approve_data === 0 && data === 0) {
                                        return "";
                                    } else if (approve_data === 1 && data === 1) {
                                        return "✓";
                                    } else if (approve_data === 0 && data === 1) {
                                        return "✓";
                                    } else {
                                        return "✖";
                                    }
                                }

                                // if (column == 16) {

                                //     return salaryDetails[row] ? salaryDetails[row].salary_history : '';
                                // }
                                // return data;

                                if (column == 16) {
                                    return salaryDetails[reversedRowIndex] ? salaryDetails[reversedRowIndex].salary_history : '';
                                }

                                return data;
                            }
                        }
                    }






                }],


                // order: [0, 'ASC'],
                columnDefs: [

                    {
                        "width": "1%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "2%",
                        "targets": [1],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "10%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [9],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [10],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [11],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [12],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [13],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [14],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [15],
                        "className": "dt-center"
                    },
                    {
                        "width": "17%",
                        "targets": [16],
                        "className": "dt-center"
                    },
                    // {
                    //     "width": "2%",
                    //     "targets": [17],
                    //     "className": "dt-center"
                    // },



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();


                    $('#salary-tab_left_staff').on('click', function() {
                        setTimeout(function() {
                            table_left_salary.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        table_left_salary.columns.adjust().draw();
                    }, 300);

                }

            });

            // setTimeout(function () {
            //     table.columns.adjust().draw();
            // }, 300);

            // table_left_salary.on('order.dt search.dt', function () {
            //     let i = 1;

            //     table_left_salary.cells(null, 0, {
            //         search: 'applied',
            //         order: 'applied'
            //     }).every(function (cell) {
            //         this.data(i++);
            //     });
            // }).draw();

            var excelButton = table_left_salary.buttons(0, null).container().appendTo($('#btn_excel2_left'));
            excelButton.addClass('export');

            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table_left_salary.columns.adjust().draw();
                }, 300);
            });

        };


        function salary_remark_left(data) {

            const decodedData = decodeURIComponent(data);

            var secondModal = new bootstrap.Modal(document.getElementById('remark_employee_salary_data_left'));
            secondModal.show();

            // $('#history_salary_remark_left').val(decodedData);


            if (decodedData === 'null') {
                // console.log(decodedData);
                $('#history_salary_remark_left').val('');
            } else {
                $('#history_salary_remark_left').val(decodedData);

            }

        }


        function load_left_staff_separation_data(separationDetails) {
            $('#view_left_employee_separation_data').DataTable().destroy();
            var table = $('#view_left_employee_separation_data').DataTable({

                data: separationDetails,
                dom: 'Blfrtip',
                // "autoWidth": true,
                // "ordering": false,
                // "scrollX": true,
                // "scrollY": "480px",
                // "scrollCollapse": true,
                // "bPaginate": false,
                // "responsive": true,
                // "order": [[0, "ASC"]],

                "columns": [{
                        "data": "id",
                        "title": "#"
                    },
                    {
                        "data": "approved_by_date",
                        "title": "Separation Date",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();
                            if (day < 10) {
                                day = '0' + day;
                            }
                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "separation_name",
                        "title": "Separation Mode"
                    },
                    {
                        "data": "approved_by",
                        "title": "Approved By"
                    },
                    {
                        "data": "remark",
                        "title": "Remark"
                    },
                    {
                        "data": "rejoin_date",
                        "title": "Rejoin Date",
                        "render": function(data, type, row) {
                            if (data === null) {
                                return " ";
                            } else {
                                var dateObj = new Date(data);
                                var day = dateObj.getDate();
                                var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                                var monthIndex = dateObj.getMonth();
                                var year = dateObj.getFullYear().toString().slice(-2);
                                if (day < 10) {
                                    day = '0' + day;
                                }
                                return day + '-' + monthNames[monthIndex] + '-' + year;
                            }

                        }
                    },

                    {
                        "data": "rejoin_emp_code",
                        "title": "Rejoin Emp Code"
                    },
                    {
                        "data": "hired_name",
                        "title": "Hired By"
                    }



                ],

                order: [0, 'ASC'],
                columnDefs: [

                    {
                        "width": "10%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "10%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [7],
                        "className": "dt-center"
                    }


                ],


                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Remark_Details_' + formatted_date;
                    }
                }],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    // $('#document-upload-tab-separation-tab').on('click', function () {
                    //     setTimeout(function () {
                    //         table.columns.adjust().draw();
                    //     }, 300);
                    // })

                }

            });
            table.on('order.dt search.dt', function() {
                let i = 1;

                table.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();

            var excelButton = table.buttons(0, null).container().appendTo($('#btn_excel3_left_staff_data'));
            excelButton.addClass('export');

        };



        function load_left_staff_remark(remarkDetails) {
            $('#view_left_remark_history_data').DataTable().destroy();
            var table = $('#view_left_remark_history_data').DataTable({

                data: remarkDetails,
                dom: 'Blfrtip',
                "autoWidth": true,
                "ordering": false,
                "scrollX": true,
                "scrollY": "280px",
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                "order": [
                    [0, "ASC"]
                ],

                "columns": [{
                        "data": "id",
                        "title": "SL"
                    },
                    {
                        "data": "approver_name",
                        "title": "By"
                    },

                    {
                        "data": "remark",
                        "title": "Notes",

                    },
                    {
                        "data": "proof_file",
                        render: function(data, type, row) {
                            if (data) {
                                return '<button type="button" class="btn btn-primary custom-maroon-btn" onclick="notes_history_file_left(\'' + encodeURIComponent(data) + '\')"> <i class="fas fa-eye"></i></button>';
                            } else {
                                return '';
                            }
                        },
                        "title": "Attached File",
                    },
                ],
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                    titleAttr: 'Excel',
                    filename: function() {
                        var current_date = new Date();
                        var months = [
                            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                        ];
                        var formatted_date = current_date.getDate() + '-' +
                            months[current_date.getMonth()] + '-' +
                            current_date.getFullYear();
                        return 'Remark_Details_' + formatted_date;
                    },
                    exportOptions: {
                        // Export only columns 0, 1, and 2
                        columns: [0, 1, 2]
                    }
                }],

                // order: [0, 'ASC'],
                columnDefs: [

                    {
                        "width": "1%",
                        "targets": [0],
                        "className": "dt-center",

                    },
                    {
                        "width": "1%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "38%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "1%",
                        "targets": [3],
                        "className": "dt-center"
                    },



                ],


                initComplete: function() {
                    $("#pageloader").fadeOut();


                    $('#document-left-staff-remark-tab').on('click', function() {
                        setTimeout(function() {
                            table.columns.adjust().draw();
                        }, 300);
                    })

                    setTimeout(function() {
                        table.columns.adjust().draw();
                    }, 300);

                }

            });
            table.on('order.dt search.dt', function() {
                let i = 1;

                table.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();

            var excelButton = table.buttons(0, null).container().appendTo($('#left_remark_btn_excel3'));
            excelButton.addClass('export');


        };





        function notes_history_file_left(data) {
            // console.log(data);
            const decodedData = decodeURIComponent(data);
            var secondModal = new bootstrap.Modal(document.getElementById('modal_history_file_left'));
            secondModal.show();

            $('#noteHistoryFiles_left').empty();

            if (decodedData === 'null') {
                console.log(decodedData);

            } else {
                $('#noteHistoryFiles_left').append('<img  src="/assets/img/uploads/' + decodedData + '">');


            }
        }




        function load_left_staff_leave_summary_data(leaveDetails) {
            $('#view_left_staff_leave_history_data').DataTable().destroy();
            var table = $('#view_left_staff_leave_history_data').DataTable({

                data: leaveDetails,

                "columns": [{
                        "data": "id",
                        "title": "#"
                    },
                    {
                        "data": "type_of_leave",
                        "title": "Type of Leave"
                    },
                    {
                        "data": "from_date",
                        "title": "From Date",
                        "render": function(data, type, row) {


                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "to_date",
                        "title": "To Date",
                        "render": function(data, type, row) {


                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep",
                                "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "number_of_days",
                        "title": "Number of Days",

                    }
                ],

                order: [0, 'ASC'],
                columnDefs: [

                    {
                        "width": "1%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "10%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "10%",
                        "targets": [4],
                        "className": "dt-center"
                    },



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                }

            });
            table.on('order.dt search.dt', function() {
                let i = 1;

                table.cells(null, 0, {
                    search: 'applied',
                    order: 'applied'
                }).every(function(cell) {
                    this.data(i++);
                });
            }).draw();

        };



        function rejoin_left_staff(emp_code, emp_photo, full_name, designation, department, division, location, mobile_number) {
            var data = {};
            data['emp_code'] = emp_code;

            data['_token'] = "{{ csrf_token() }}";

            // $('#hidden_emp_code1').val(emp_code);


            $('#date_of_join').val('');
            $('#rejoined_emp_id').val('');
            $('#rejoin_employee_mobile_num').val('');
            $('#rejoin_remark').val('');
            $('#rejoin_hired_by_name').val('');
            $('#rejoined_old_emp_id').val('');
            $('#employee_rejoin_type').val(1);

            $('#hide_new_emp_id').show();
            $('#hide_old_emp_id').hide();




            // $('#emp_photo').val(emp_photo);
            $('#rejoin_employee_id').html(emp_code);
            $('#hidden_emp_id').val(emp_code);
            $('#rejoin_employee_name').html(full_name);
            $('#rejoin_employee_designation').html(designation);
            $('#rejoin_employee_department').html(department);
            $('#rejoin_employee_division').html(division);
            $('#hidden_mobile_number').val(mobile_number);





            // $('#date_of_birth').val(date_of_birth);
            // $('#gender').val(gender);
            // $('#adhar_number').val(adhar_number);
            // $('#emergency_contact_name1').val(emergency_contact_name1);
            // $('#emergency_contact_number1').val(emergency_contact_number1);

            // $('#reference_location').val(reference_location);
            // // $('#location').val(location);
            // $('#status_of_stay').val(status_of_stay);
            // $('#reference').val(reference);
            // $('#staff').val(staff);


            // $('#basic').val(basic);
            // $('#points').val(points);
            // $('#point_values').val(point_values);
            // $('#total_salary').val(total_salary);
            // $('#ESI').val(ESI);

            // $('#PF').val(PF);
            // $('#bonus').val(bonus);
            // $('#other_allowance').val(other_allowance);
            // $('#total_CTC').val(total_CTC);
            // $('#PF_deduction').val(PF_deduction);
            // $('#ESI_deduction').val(ESI_deduction);
            // $('#TDS').val(TDS);
            // $('#other_allowance_deduction').val(other_allowance_deduction);
            // $('#total_deduction').val(total_deduction);
            // $('#total_payable_salary').val(total_payable_salary);



            // $('#CTC_deduction').val(CTC_deduction);
            // $('#PF_number').val(PF_number);
            // $('#employee_contribution').val(employee_contribution);
            // $('#employeer_contribution').val(employeer_contribution);


            // $('#payment_type').val(payment_type);
            // $('#bank_name').val(bank_name);
            // $('#account_number').val(account_number);
            // $('#IFSC_code').val(IFSC_code);
            // $('#branch').val(branch);
            // $('#bank_proof').val(bank_proof);

            // $('#designation_id').val(designation_id);
            // $('#department_id').val(department_id);
            // $('#division_id').val(division_id);
            // $('#location_id').val(location_id);

            $('#full_name').val(full_name);


            $('#rejoin_employee_image_update_view_2').empty();


            $('#rejoin_employee_image_update_view_2').append('<img height="200px" width="200px" src="/assets/img/uploads/' + emp_photo + '">');


        }




        $('#employee_rejoin_details').submit(function(e) {
            e.preventDefault();
            if ($('#employee_rejoin_details').valid()) {


                var data = {};

                var hidden_date_of_join = $('#hidden_date_of_join').val();
                var rejoined_emp_id = $('#rejoined_emp_id').val();
                var mobile_number = $('#rejoin_employee_mobile_num').val();
                var old_emp_code = $('#hidden_emp_id').val();
                var rejoin_approved_by = $('#rejoin_approved_by').val();
                var remark = $('#rejoin_remark').val();
                var rejoin_hired_by_name = $('#rejoin_hired_by_name').val();
                var employee_rejoin_type = $('#employee_rejoin_type').val();


                data['hidden_date_of_join'] = hidden_date_of_join;
                data['rejoined_emp_id'] = rejoined_emp_id;
                data['mobile_number'] = mobile_number;
                data['old_emp_code'] = old_emp_code;
                data['rejoin_approved_by'] = rejoin_approved_by;
                data['remark'] = remark;
                data['rejoin_hired_by_name'] = rejoin_hired_by_name;
                // $("#pageloader").fadeIn();
                data['employee_rejoin_type'] = employee_rejoin_type;



                data['_token'] = "{{ csrf_token() }}";

                $.ajax({
                    type: 'POST',
                    url: 'insert_rejoin_employee_details',
                    data: data,

                    success: function(result) {
                        var obj = jQuery.parseJSON(result);

                        if (obj == 'Exist') {
                            Swal.fire({
                                position: "top",
                                icon: 'danger',
                                text: 'Data already Exist!',
                            })

                        } else {
                            Swal.fire({
                                position: "top",
                                icon: 'success',
                                text: 'Rejoined Successfully',

                            })
                            setTimeout(function() {
                                Swal.close()
                            }, 4000);
                            $(".btn-close").click();

                            load_employee_resign_details();

                            load_employee_master_data();
                            reset_left_staff();
                            load_left_Staff_data();

                        }
                    },
                })
            }
        })

        function reset_left_staff() {
            $('#date_of_join').val('');
            $('#rejoin_hired_by_name').val('');
            $('#rejoined_emp_id').val('');
            $('#rejoin_employee_mobile_num').val('');
            $('#hidden_emp_id').val('');

            $('#rejoin_remark').val('');

        }


        function load_active_staff() {

            $("#pageloader").fadeIn();
            load_employee_master_data();

        }

        function load_left_staff() {
            $("#pageloader").fadeIn();
            load_left_Staff_data();

        }



        function load_on_notice_data() {
            $("#pageloader").fadeIn();
            retrive_on_notice_employees();

        }


        function load_long_leave_data() {
            $("#pageloader").fadeIn();
            retrive_long_leave_employees();

        }



        function load_others_status_emp() {
            $("#pageloader").fadeIn();
            retrive_other_separated_employee();

        }


        function load_all_employees() {
            $("#pageloader").fadeIn();
            retrive_all_employee_data();

        }



        function edit_employee_details(emp_code, emp_photo, full_name, designation, department, division) {
            var data = {};
            data['emp_code'] = emp_code;

            data['_token'] = "{{ csrf_token() }}";

            $('#edit_employee_id_history').html(emp_code);
            $('#edit_employee_name_history').html(full_name);



            // $('#employee_photo_input').val('');



            $.ajax({
                type: 'post',
                url: "hr_tool_edit",
                data: data,
                success: function(returnData) {

                    var obj = jQuery.parseJSON(returnData);

                    $('#image_preview').empty();

                    $('#employee_photo_input').val('');
                    $('#image_preview').append('<img height="200px" width="200px" src="/assets/img/uploads/' + obj[0].emp_photo + '">');

                    $('#employee_old_photo').val(obj[0].emp_photo);

                    $('#edit_employee_id').val(obj[0].emp_code);
                    $('#emp_name').val(obj[0].full_name);
                    $('#edit_mobile_number').val(obj[0].mobile_number);

                    var dob = obj[0].date_of_birth;
                    var dateOfJoin = obj[0].date_of_join;

                    var formattedDOB = format_date(dob);
                    var formattedDateOfJoin = format_date(dateOfJoin);

                    $('#edit_dob').val(formattedDOB);
                    $('#edit_doj').val(formattedDateOfJoin);


                    $('#hidden_date_of_birth').val(obj[0].date_of_birth);
                    $('#edit_hidden_date_of_join').val(obj[0].date_of_join);
                    $('#edit_gender').val(obj[0].gender);
                    $('#edit_aadhar_number').val(obj[0].adhar_number);
                    $('#edit_emergency_contact_name').val(obj[0].emergency_contact_name1);
                    $('#edit_emergency_contact_number').val(obj[0].emergency_contact_number1);
                    $('.cpi-ext-txt').text(obj[0].country_code);



                    var countryNames = {
                        '+91': '🇮🇳',
                        '+1': '🇺🇸',
                        '+977': '🇳🇵',
                        '+975': '🇧🇹',
                        '+880': '🇧🇩',
                        '+971': '🇦🇪'
                    };

                    $('.me-1').html(countryNames[obj[0].country_code]);


                    $('#edit_relationship').val(obj[0].relationship);

                    $('#edit_department').val(obj[0].department);
                    $('#edit_division').val(obj[0].division);
                    $('#edit_reference_location').val(obj[0].reference_location);
                    $('#edit_designation').val(obj[0].designation);
                    $('#edit_status_of_stay').val(obj[0].status_of_stay);
                    $('#agent').val(obj[0].agent);
                    $('#Staff').val(obj[0].staff);
                    $('#level').val(obj[0].level);
                    //$('#edit_reference').val(obj[0].reference);

                    var level_data = obj.level_data;

                    var emp_code = obj[0].emp_code;
                    var emp_codes = String(emp_code);

                    var levelFound = false;
                    if (level_data.length == 0 || level == null) {
                        // console.log(1);
                        levelFound = true;

                        $('#Basic').val(formatWithCommas(obj[0].basic));
                        $('#points').val(formatWithCommas(obj[0].points));
                        $('#point_values').val(formatWithCommas(obj[0].point_values));
                        $('#total_salary').val(formatWithCommas(obj[0].total_salary));
                        $('#edit_esi').val(formatWithCommas(obj[0].ESI));

                        $('#bonus').val(formatWithCommas(obj[0].bonus));
                        $('#other_allowance').val(formatWithCommas(obj[0].other_allowance));
                        $('#total_ctc').val(formatWithCommas(obj[0].total_CTC));
                        $('#edit_pf').val(formatWithCommas(obj[0].PF));

                        $('#monthly_deduction_employeer_contrivutions').val(formatWithCommas(obj[0].employeer_contribution_deduction));
                        $('#monthly_deduction_employeer_share').val(formatWithCommas(obj[0].employee_share));
                        // $('#pf_deduction').val(obj[0].PF_deduction);
                        $('#esi_deduction').val(formatWithCommas(obj[0].ESI_deduction));
                        $('#pt_edit_deduction').val(formatWithCommas(obj[0].pt_deduction));

                        $('#tds_deduction').val(formatWithCommas(obj[0].TDS));
                        $('#other_allowance_deduction').val(formatWithCommas(obj[0].other_allowance_deduction));
                        $('#total_monthly_deduction').val(formatWithCommas(obj[0].total_deduction));
                        $('#total_payable_salary').val(formatWithCommas(obj[0].total_payable_salary));
                        // $('#CTC_deduction').val(obj[0].CTC_deduction);

                        $('#pf_Number_morethen_0').val(obj[0].PF_number);
                        $('#uan_number').val(obj[0].UAN_number);
                        // $('#Employee_contribution').val(obj[0].employee_contribution);
                        // $('#Employeer_contribution').val(obj[0].employeer_contribution);

                        var pf_num = $('#edit_pf').val();

                        if (pf_num == '') {

                            $('#pf_uan').hide();
                            $('#employee_condributions').hide();

                        } else {
                            $('#pf_uan').show();
                            $('#employee_condributions').show();
                        }


                    } else {

                        for (var i = 0; i < level_data.length; i++) {
                            if (level_data[i] != emp_codes) {
                                levelFound = false;
                                // console.log(2);

                                $('#Basic').val(formatWithCommas(obj[0].basic));
                                $('#points').val(formatWithCommas(obj[0].points));
                                $('#point_values').val(formatWithCommas(obj[0].point_values));
                                $('#total_salary').val(formatWithCommas(obj[0].total_salary));
                                $('#edit_esi').val(formatWithCommas(obj[0].ESI));

                                $('#bonus').val(formatWithCommas(obj[0].bonus));
                                $('#other_allowance').val(formatWithCommas(obj[0].other_allowance));
                                $('#total_ctc').val(formatWithCommas(obj[0].total_CTC));

                                $('#monthly_deduction_employeer_contrivutions').val(formatWithCommas(obj[0].employeer_contribution_deduction));
                                $('#monthly_deduction_employeer_share').val(formatWithCommas(obj[0].employee_share));
                                $('#edit_pf').val(formatWithCommas(obj[0].PF));
                                // $('#pf_deduction').val(obj[0].PF_deduction);
                                $('#edit_pf').val(formatWithCommas(obj[0].PF));
                                $('#esi_deduction').val(formatWithCommas(obj[0].ESI_deduction));
                                $('#pt_edit_deduction').val(formatWithCommas(obj[0].pt_deduction));

                                $('#tds_deduction').val(formatWithCommas(obj[0].TDS));
                                $('#other_allowance_deduction').val(formatWithCommas(obj[0].other_allowance_deduction));
                                $('#total_monthly_deduction').val(formatWithCommas(obj[0].total_deduction));
                                $('#total_payable_salary').val(formatWithCommas(obj[0].total_payable_salary));
                                // $('#CTC_deduction').val(obj[0].CTC_deduction);

                                $('#pf_Number_morethen_0').val(formatWithCommas(obj[0].PF_number));
                                $('#uan_number').val(formatWithCommas(obj[0].UAN_number));
                                // $('#Employee_contribution').val(obj[0].employee_contribution);
                                // $('#Employeer_contribution').val(obj[0].employeer_contribution);


                                var pf_num = $('#edit_pf').val();

                                if (pf_num == '') {

                                    $('#pf_uan').hide();
                                    $('#employee_condributions').hide();

                                } else {
                                    $('#pf_uan').show();
                                    $('#employee_condributions').show();
                                }

                                break;
                            }
                        }
                    }


                    // If level is not found in level_data, store data in fields and make them hidden
                    if (!levelFound) {

                        $('#Basic').val(obj[0].basic).attr('type', 'hidden');
                        // $('#Basic').attr('type', 'hidden');

                        $('#points').val(obj[0].points).attr('type', 'hidden').prop('disabled', true);

                        $('#point_values').val(obj[0].point_values).attr('type', 'hidden');
                        $('#total_salary').val(obj[0].total_salary).attr('type', 'hidden');
                        $('#edit_esi').val(obj[0].ESI).attr('type', 'hidden');
                        $('#edit_pf').val(obj[0].PF).attr('type', 'hidden');

                        $('#bonus').val(obj[0].bonus).attr('type', 'hidden');
                        $('#other_allowance').val(obj[0].other_allowance).attr('type', 'hidden');
                        $('#total_ctc').val(obj[0].total_CTC).attr('type', 'hidden');


                        $('#monthly_deduction_employeer_contrivutions').val(obj[0].employeer_contribution_deduction).attr('type', 'hidden');
                        $('#monthly_deduction_employeer_share').val(obj[0].employee_share).attr('type', 'hidden');
                        // $('#pf_deduction').val(obj[0].PF_deduction).attr('type', 'hidden');
                        $('#esi_deduction').val(obj[0].ESI_deduction).attr('type', 'hidden');
                        $('#pt_edit_deduction').val(obj[0].pt_deduction).attr('type', 'hidden');
                        // $('#pt_edit_deduction').val(formatWithCommas(obj[0].pt_deduction));

                        $('#tds_deduction').val(obj[0].TDS).attr('type', 'hidden');
                        $('#other_allowance_deduction').val(obj[0].other_allowance_deduction).attr('type', 'hidden');
                        $('#total_monthly_deduction').val(obj[0].total_deduction).attr('type', 'hidden');
                        $('#total_payable_salary').val(obj[0].total_payable_salary).attr('type', 'hidden');
                        $('#CTC_deduction').val(obj[0].CTC_deduction).attr('type', 'hidden');

                        $('#pf_Number_morethen_0').val(obj[0].PF_number).attr('type', 'hidden');
                        $('#uan_number').val(obj[0].UAN_number).attr('type', 'hidden');
                        // $('#Employee_contribution').val(obj[0].employee_contribution).attr('type', 'hidden');
                        // $('#Employeer_contribution').val(obj[0].employeer_contribution).attr('type', 'hidden');

                        var pf_num = $('#edit_pf').val();

                        if (pf_num == '') {

                            $('#pf_uan').hide();
                            $('#employee_condributions').hide();

                        } else {
                            $('#pf_uan').show();
                            $('#employee_condributions').show();
                        }

                    } else {


                        $('#Basic').attr('type', 'text');
                        $('#points').prop('disabled', false);
                        // $('#points').val(obj[0].points).attr('type', 'hidden').prop('disabled', true);

                        $('#point_values').attr('type', 'text');
                        $('#total_salary').attr('type', 'text');
                        $('#edit_esi').attr('type', 'text');
                        $('#edit_pf').attr('type', 'text');

                        $('#bonus').attr('type', 'text');
                        $('#other_allowance').attr('type', 'text');
                        $('#total_ctc').attr('type', 'text');


                        $('#monthly_deduction_employeer_contrivutions').attr('type', 'text');
                        $('#monthly_deduction_employeer_share').attr('type', 'text');
                        // $('#pf_deduction').attr('type', 'text');
                        $('#esi_deduction').attr('type', 'text');
                        $('#pt_edit_deduction').attr('type', 'text');

                        $('#tds_deduction').attr('type', 'text');
                        $('#other_allowance_deduction').attr('type', 'text');
                        $('#total_monthly_deduction').attr('type', 'text');
                        $('#total_payable_salary').attr('type', 'text');
                        $('#CTC_deduction').attr('type', 'text');

                        $('#pf_Number_morethen_0').attr('type', 'text');
                        $('#uan_number').attr('type', 'text');
                        // $('#Employee_contribution').attr('type', 'text');
                        // $('#Employeer_contribution').attr('type', 'text');

                        var pf_num = $('#edit_pf').val();

                        if (pf_num == '') {

                            $('#pf_uan').hide();
                            $('#employee_condributions').hide();

                        } else {
                            $('#pf_uan').show();
                            $('#employee_condributions').show();
                        }

                    }




                    $('#edit_pf').on('change', function() {
                        if ($('#edit_pf').val() == '') {
                            $('#pf_Number_morethen_0').val('');
                            $('#uan_number').val('');
                            $('#Employee_contribution').val('');
                            $('#Employeer_contribution').val('');

                            $('#pf_uan').hide();
                            $('#employee_condributions').hide();
                        } else {
                            $('#pf_uan').show();
                            $('#employee_condributions').show();
                        }
                    });

                    $('#edit_payment_type').val(obj[0].payment_type);
                    $('#edit_bank_name').val(obj[0].bank_name);
                    $('#edit_account_number').val(obj[0].account_number);
                    $('#edit_ifsc_code').val(obj[0].IFSC_code);
                    $('#edit_branch_name').val(obj[0].branch);


                    if (obj[0].bank_proof) {

                        $('#upload_bank_details').text('Attached..');
                    } else {

                        $('#upload_bank_details').text('Not Attached..');
                    }

                    $('#payment_proof_old_pic').val(obj[0].bank_proof);

                    $("#edit_reference").val(obj[0].reference);


                    if ($('#edit_reference').val() === "Staff") {


                        $('#staff_drop_down').show();
                        $('#agent_drop_down').hide();
                    } else if ($('#edit_reference').val() === "Agency") {

                        $('#agent_drop_down').show();
                        $('#staff_drop_down').hide();
                    } else {
                        $('#staff_drop_down').hide();
                        $('#agent_drop_down').hide();
                    }


                    $('#edit_reference').on('change', function() {
                        if ($('#edit_reference').val() === "Staff") {
                            $('#agent').val('');
                            $('#staff_drop_down').show();
                            $('#agent_drop_down').hide();
                        } else if ($('#edit_reference').val() === "Agency") {
                            $('#Staff').val('');
                            $('#agent_drop_down').show();
                            $('#staff_drop_down').hide();
                        } else {
                            $('#agent').val('');
                            $('#Staff').val('');
                            $('#staff_drop_down').hide();
                            $('#agent_drop_down').hide();
                        }
                    });


                    if ($('#edit_payment_type').val() === "Bank Transfer") {
                        $('#master_bank_name').show();
                        $('#master_account_number').show();
                        $('#master_branch_number').show();
                    } else {
                        reset_bank_documents();
                        $('#master_bank_name').hide();
                        $('#master_account_number').hide();
                        $('#master_branch_number').hide();
                    }


                    $('#edit_payment_type').on('change', function() {
                        if ($('#edit_payment_type').val() === "Bank Transfer") {
                            $('#master_bank_name').show();
                            $('#master_account_number').show();
                            $('#master_branch_number').show();
                        } else {
                            reset_bank_documents();
                            $('#master_bank_name').hide();
                            $('#master_account_number').hide();
                            $('#master_branch_number').hide();
                        }
                    });


                }
            });

            function format_date(dateString) {
                var date = new Date(dateString);
                var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                var day = date.getDate();
                var monthIndex = date.getMonth();
                var year = date.getFullYear();
                var formattedDate = day + '-' + months[monthIndex] + '-' + year;
                return formattedDate;
            }

        }






        function reset_bank_documents() {
            $('#edit_bank_name').val('');
            $('#edit_account_number').val('');
            $('#edit_ifsc_code').val('');
            $('#edit_branch_name').val('');
            $('#uploadInput').val('');

        }






        $('#edit_hr_tool').submit(function(e) {
            e.preventDefault();
            if ($('#edit_hr_tool').valid()) {

                // $("#pageloader").fadeIn();


                var data = {};

                var emp_name = $('#emp_name').val();
                var dob = $('#hidden_date_of_birth').val();
                var separation_approved_name_level_one = $('#separation_approved_name_level_one').val();
                var hidden_separation_approve_date_level_one = $('#hidden_separation_approve_date_level_one').val();
                var separation_request_option = $("#separation_request_option").val();
                var resign_text_area = $("#resign_text_area").val();
                var separation_remarks_approval_one = $("#separation_remarks_approval_one").val();


                data['emp_name'] = emp_name;
                data['dob'] = dob;
                data['separation_approved_name_level_one'] = separation_approved_name_level_one;
                data['hidden_separation_approve_date_level_one'] = hidden_separation_approve_date_level_one;
                data['separation_request_option'] = separation_request_option;
                data['resign_text_area'] = resign_text_area;
                data['separation_remarks_approval_one'] = separation_remarks_approval_one;

                data['_token'] = "{{ csrf_token() }}";

                $.ajax({
                    type: 'POST',
                    url: 'request_for_level_one_separation_approval',
                    data: data,
                    // success: function(result) {
                    //     var obj = jQuery.parseJSON(result);
                    //     if (obj == 'Exist') {
                    //         alert(' Data already Exist!');
                    //     } else {
                    //         alert('Separation Approval Level One Compleated');
                    //         $(".btn-close").click();
                    //         load_employee_master_separation();
                    //     }

                    // }

                    success: function(result) {
                        var obj = jQuery.parseJSON(result);

                        if (obj == 'Exist') {
                            Swal.fire({
                                position: "top",
                                icon: 'danger',
                                text: 'Data already Exist!',
                            })


                        } else {
                            Swal.fire({
                                position: "top",
                                icon: 'success',
                                text: 'Separation Approval Level One Compleated.',

                            })
                            setTimeout(function() {
                                Swal.close()
                            }, 1000);
                            $(".btn-close").click();
                            load_employee_master_separation();



                        }
                    },

                })
            }
        })


        $(function() {
            $("#emp_name ,#edit_emergency_contact_name").on('input', function() {
                var inputVal = $(this).val();
                var words = inputVal.toLowerCase().split(' ');

                for (var i = 0; i < words.length; i++) {
                    words[i] = words[i].charAt(0).toUpperCase() + words[i].substring(1);
                }

                var capitalizedInput = words.join(' ');
                $(this).val(capitalizedInput.replace(/\d+/g, ''));
            }).keypress(function(e) {
                var keyCode = e.keyCode || e.which;
                var isValid = /^[A-Za-z\s]+$/.test(String.fromCharCode(
                    keyCode));
                return isValid;
            });
        });

        function validate_phone_number(country_code) {
            var phoneNumberInput = $('#edit_emergency_contact_number');
            var minLength = 0;
            var maxLength = 0;
            var regex;

            switch (country_code) {
                case '+91':
                    minLength = maxLength = 10;
                    regex = /^[6-9]{10}$/;

                    break;
                case '+1':
                    minLength = maxLength = 10;
                    regex = /^[1-9]{10}$/;
                    break;
                case '+977':
                    minLength = maxLength = 8;

                    regex = /^[0-9]{8}$/;
                    break;
                case '+975':
                    minLength = maxLength = 8;
                    regex = /^[0-9]{8}$/;
                    break;
                case '+971':
                    minLength = maxLength = 10;
                    regex = /^[2-9]{10}$/;
                    break;
                case '+880':
                    minLength = maxLength = 11;
                    regex = /^[1-9]{11}$/;
                    break;
                default:
                    break;
            }


            phoneNumberInput.attr('minlength', minLength);
            phoneNumberInput.attr('maxlength', maxLength);
            phoneNumberInput.attr('pattern', regex);
        }






        function retrive_department_drop_down() {

            $.ajax({
                type: 'post',
                url: "get_department_drop_down",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#edit_department').empty();

                    var s = '<option value="">select</option>';
                    $('#edit_department').append(s);


                    $.each(arr, function(key, val) {
                        $('#edit_department').append('<option value = "' + val.id + '">' + val
                            .department +
                            '</option>');

                    });

                }
            });

        }




        function retrive_division_drop_down() {

            $.ajax({
                type: 'post',
                url: "get_division_drop_down",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#edit_division').empty();

                    var s = '<option value="">select</option>';
                    $('#edit_division').append(s);


                    $.each(arr, function(key, val) {
                        $('#edit_division').append('<option value = "' + val.id + '">' + val
                            .division +
                            '</option>');

                    });

                }
            });

        }






        function retrive_designation_drop_down() {

            $.ajax({
                type: 'post',
                url: "get_designation_drop_down",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#edit_designation').empty();

                    var s = '<option value="">select</option>';
                    $('#edit_designation').append(s);


                    $.each(arr, function(key, val) {
                        $('#edit_designation').append('<option value = "' + val.id + '">' + val
                            .designation +
                            '</option>');

                    });

                }
            });

        }



        function retrive_staff_drop_down() {

            $.ajax({
                type: 'post',
                url: "get_staff_drop_down",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#Staff').empty();

                    var s = '<option value="">select</option>';
                    $('#Staff').append(s);


                    $.each(arr, function(key, val) {
                        $('#Staff').append('<option value = "' + val.id + '">' + val.emp_code + '  ' + val.full_name + '</option>');

                    });

                }
            });

        }


        function retrive_hired_by_name_drop_down() {

            $.ajax({
                type: 'post',
                url: "get_hired_by_name_drop_down",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#rejoin_hired_by_name').empty();

                    var s = '<option value="">select</option>';
                    $('#rejoin_hired_by_name').append(s);


                    $.each(arr, function(key, val) {
                        $('#rejoin_hired_by_name').append('<option value = "' + val.id + '">' + val.hired_by_name + '</option>');

                    });

                }
            });

        }

        function retrive_agent_drop_down() {

            $.ajax({
                type: 'post',
                url: "get_agent_drop_down",
                data: data,
                success: function(data) {

                    var arr = jQuery.parseJSON(data);

                    $('#agent').empty();

                    var s = '<option value="">select</option>';
                    $('#agent').append(s);


                    $.each(arr, function(key, val) {
                        $('#agent').append('<option value = "' + val.id + '">' + val.agent_name + '</option>');

                    });

                }
            });

        }

        // function displayImage(input) {
        //     var file = input.files[0];
        //     if (file) {
        //         var reader = new FileReader();
        //         reader.onload = function (e) {
        //             $('#upload_bank_details').html('<img src="' + e.target.result +
        //                 '" alt="Uploaded Image" style="max-width: 100%; max-height: 100%;">');



        //         };
        //         reader.readAsDataURL(file);
        //     }
        // }


        function preview_image(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#image_preview').html('<img src="' + e.target.result +
                        '" style="max-width: 100%;" />');

                    $('#image_preview_2').html('<img src="' + e.target.result +
                        '" style="max-width: 100%;" />');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $('#employee_photo_input,#employee_photo_input2').change(function() {
            $('#image_preview').html('');
            $('#image_preview_2').html('');
            preview_image(this);
        });



        // $('#attach_note_file').change(function () {
        //     proviw_note_files(this);
        // });



        // function proviw_note_files(input) {
        //     if (input.files && input.files[0]) {
        //         var reader = new FileReader();
        //         reader.onload = function (e) {
        //             $('#image_preview').html('<img src="' + e.target.result +
        //                 '" style="max-width: 100%;" />');

        //             $('#image_preview_2').html('<img src="' + e.target.result +
        //                 '" style="max-width: 100%;" />');
        //         }
        //         reader.readAsDataURL(input.files[0]);
        //     }
        // }


        $('#edit_ifsc_code').on('change', function() {
            $('#edit_branch_name').val('');
            retrieve_branch_details();
        });

        function retrieve_branch_details() {
            var ifsc_code = $('#edit_ifsc_code').val();
            $.get('https://ifsc.razorpay.com/' + ifsc_code)
                .done(function(data) {
                    $('#edit_branch_name').val(data['BRANCH']);
                    $('#edit_ifsc_code').removeClass('error-border').addClass('success-border');
                    $('#edit_error_23').text('');
                    $("#submit_button").prop("disabled", false);
                })
                .fail(function(jqXHR, textStatus, errorThrown) {
                    $('#edit_error_23').text('IFSC Code not Working');
                    $('#edit_ifsc_code').removeClass('success-border').addClass('error-border');
                    $("#submit_button").prop("disabled", true);
                });
        }



        $('#hr_tools').submit(function(e) {
            e.preventDefault();


            var inputIds = [
                'Basic',
                'point_values',
                'total_salary',
                'edit_esi',
                'edit_pf',
                'bonus',
                'other_allowance',
                'total_ctc',
                'monthly_deduction_employeer_contrivutions',
                'monthly_deduction_employeer_share',
                'esi_deduction',
                'pt_edit_deduction',
                'tds_deduction',
                'total_payable_salary',
                'total_monthly_deduction',
                'other_allowance_deduction'
            ];

            inputIds.forEach(function(id) {
                var inputField = $('#' + id);
                var currentValue = inputField.val().replace(/,/g, ''); // Remove commas
                if (currentValue) {
                    var roundedValue = Math.ceil(parseFloat(currentValue)); // Round up
                    inputField.val(roundedValue); // Set the rounded value
                } else {
                    inputField.val(''); // Clear if empty
                }
            });


            // $('#employee_photo_input').val('');


            var isValid = true;



            var imageExists = $('#image_preview img').attr('src') && $('#image_preview img').attr('src') !== '/assets/img/uploads/';
            var employeePhotoInputValue = $('#employee_photo_input').val();

            if (!imageExists && !employeePhotoInputValue) {

                $('#edit_error_1').text('Please Upload Employee Image.');
                return;
            } else {
                $('#edit_error_1').text('');
            }

            if (!isValid) {

                return;
            }

            var formData = new FormData(this);

            var countryCode = $('.cpi-ext-txt').text().trim();
            formData.append('country_code', countryCode);

            if ($('#hr_tools').valid()) {
                $.ajax({
                    url: 'update_employee_details',
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(returndata) {
                        var arr = jQuery.parseJSON(returndata);
                        if (arr == 'updated') {
                            alert("Employee Data Updated  Successfully");
                            $('#ExtralargeEdit').modal('hide');

                        }
                        setTimeout(function() {
                            Swal.close()
                        }, 4000);
                        // load_active_staff();
                        load_employee_master_data();


                    },

                    success: function(result) {
                        var obj = jQuery.parseJSON(result);

                        if (obj == 'updated') {
                            Swal.fire({
                                position: "top",
                                icon: 'danger',
                                text: 'Employee Data Updated Successfully',
                            })
                            $('#ExtralargeEdit').modal('hide');

                        }
                        setTimeout(function() {
                            Swal.close()
                        }, 4000);
                        // load_active_staff();
                        load_employee_master_data();
                    },


                });
            }

        });


        // remark tab   
        // 


        $('#update_employee_remark').submit(function(e) {
            e.preventDefault();
            // var emp_update_remark = $("#emp_update_remark").val();
            // var employee_code = $("#employee_code").val();

            // data['emp_update_remark'] = emp_update_remark;
            // data['employee_code'] = employee_code;
            // data['proof_file'] =  $("#attach_note_file").val();

            var formData = new FormData(this);


            data['_token'] = "{{ csrf_token() }}";

            if ($('#update_employee_remark').valid()) {
                $.ajax({
                    type: 'POST',
                    url: 'update_remark',
                    data: formData,
                    contentType: false,
                    processData: false,
                    // success: function(result) {

                    //     var obj = jQuery.parseJSON(result);
                    //     $("#pageloader").fadeOut();
                    //     if (obj == 'Exist') {
                    //         alert(' Data already Exist!');

                    //     } else {
                    //         alert('Remark Updated Successfully.');
                    //         $("#emp_update_remark").val('');
                    //         $(".btn-close").click();
                    //     }
                    // }

                    success: function(result) {
                        var obj = jQuery.parseJSON(result);

                        if (obj == 'Exist') {
                            Swal.fire({
                                position: "top",
                                icon: 'danger',
                                text: 'Data already Exist!',
                            })


                        } else {
                            Swal.fire({
                                position: "top",
                                icon: 'success',
                                text: 'Remark Updated Successfully.',

                            })
                            setTimeout(function() {
                                Swal.close()
                            }, 1000);
                            $(".btn-close").click();
                            $("#emp_update_remark").val('');


                        }
                    },
                })
            }

        });






        // 19-12-2024


        var table8;

        function retrive_on_notice_employees() {
            $('#employee_on_notice_data').DataTable().destroy();
            table8 = $('#employee_on_notice_data').DataTable({
                // "autoWidth": false,
                "pageLength": 100,
                "scrollX": true,
                "ordering": true,
                "order": [0, 'DESC'],
                "scrollY": "450px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                "ajax": {
                    url: "get_on_notice_emp_data", // Ajax request
                    type: "get",
                    data: data,
                },


                "columns": [{
                        "data": "id",
                        "title": "ID",

                    },
                    {
                        "data": "emp_code",
                        "title": "Emp ID",

                    },
                    {
                        "data": "full_name",
                        "title": "Name"
                    },

                    {
                        "data": "mobile_number",
                        "title": "Mobile Number"
                    },

                    {
                        "data": "department",
                        "title": "Dept"
                    },

                    {
                        "data": "division",
                        "title": "Division",


                    },
                    {
                        "data": "reference_location",
                        "title": "Location",


                    },
                    {
                        "data": "designation",
                        "title": "Designation",


                    },
                    {
                        "data": "date_of_join",
                        "title": "DOJ",
                        "className": "no-break",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }


                    },
                    {
                        data: "id",
                        render: function(data, full, row) {
                            var emp_code = row['emp_code'];
                            var emp_photo = row['emp_photo'];
                            var full_name = row['full_name'];
                            var designation = row['designation'];

                            var department = row['department'];
                            var division = row['division'];
                            var marital_status = row['marital_status'];
                            var status_visible = row['status_visible'];

                            return '<div class="buttons-center">' +
                                '<button id="previous_button" data-bs-toggle="modal" data-bs-target="#ExtralargeModal" onclick="view_history_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">History</button> ' +
                                '<button id="reset_btn" data-bs-toggle="modal" data-bs-target="#ExtralargeModal3" onclick="view_update_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">Update</button>' +

                                (status_visible == 1 ? '' :
                                    '<button id="third_button" data-bs-toggle="modal" data-bs-target="#ExtralargeEdit" onclick="edit_employee_details(\'' + emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                    designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn"><i class="fa fa-edit"></i></button>'
                                ) +

                                '</div>';


                        }
                    }


                ],

                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "orderable": true,
                        "className": "dt-center",
                        "searching": true,
                        "visible": false
                    }, // data alignments  
                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center",
                    }



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#home-tab_active_staff').on('click', function() {
                        setTimeout(function() {
                            table8.columns.adjust().draw();
                        }, 300);
                    })



                    // table.on('order.dt search.dt', function () {
                    //     let i = 1;

                    //     table.cells(null, 0, {
                    //         search: 'applied',
                    //         order: 'applied'
                    //     }).every(function (cell) {
                    //         this.data(i++);
                    //     });
                    // }).draw();



                    // setTimeout(function () {
                    //     table.columns.adjust().draw();
                    // }, 300);


                }

            });



            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table8.columns.adjust().draw();
                }, 300);
            });


        };

        var table9;

        function retrive_long_leave_employees() {
            $('#employee_long_leave_data').DataTable().destroy();
            table9 = $('#employee_long_leave_data').DataTable({
                // "autoWidth": false,
                "pageLength": 100,
                "scrollX": true,
                "ordering": true,
                "order": [0, 'DESC'],
                "scrollY": "450px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                "ajax": {
                    url: "get_long_leave_emp_data", // Ajax request
                    type: "get",
                    data: data,
                },


                "columns": [{
                        "data": "id",
                        "title": "ID",

                    },
                    {
                        "data": "emp_code",
                        "title": "Emp ID",

                    },
                    {
                        "data": "full_name",
                        "title": "Name"
                    },

                    {
                        "data": "mobile_number",
                        "title": "Mobile Number"
                    },

                    {
                        "data": "department",
                        "title": "Dept"
                    },

                    {
                        "data": "division",
                        "title": "Division",


                    },
                    {
                        "data": "reference_location",
                        "title": "Location",


                    },
                    {
                        "data": "designation",
                        "title": "Designation",


                    },
                    {
                        "data": "date_of_join",
                        "title": "DOJ",
                        "className": "no-break",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }


                    },
                    {
                        data: "id",
                        render: function(data, full, row) {
                            var emp_code = row['emp_code'];
                            var emp_photo = row['emp_photo'];
                            var full_name = row['full_name'];
                            var designation = row['designation'];

                            var department = row['department'];
                            var division = row['division'];
                            var marital_status = row['marital_status'];
                            var status_visible = row['status_visible'];

                            return '<div class="buttons-center">' +
                                '<button id="previous_button" data-bs-toggle="modal" data-bs-target="#ExtralargeModal" onclick="view_history_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">History</button> ' +
                                '<button id="reset_btn" data-bs-toggle="modal" data-bs-target="#ExtralargeModal3" onclick="view_update_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">Update</button>' +

                                (status_visible == 1 ? '' :
                                    '<button id="third_button" data-bs-toggle="modal" data-bs-target="#ExtralargeEdit" onclick="edit_employee_details(\'' + emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                    designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn"><i class="fa fa-edit"></i></button>'
                                ) +

                                '</div>';


                        }
                    }


                ],

                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "orderable": true,
                        "className": "dt-center",
                        "searching": true,
                        "visible": false
                    }, // data alignments  
                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center",
                    }



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#home-tab_active_staff').on('click', function() {
                        setTimeout(function() {
                            table9.columns.adjust().draw();
                        }, 300);
                    })



                    // table.on('order.dt search.dt', function () {
                    //     let i = 1;

                    //     table.cells(null, 0, {
                    //         search: 'applied',
                    //         order: 'applied'
                    //     }).every(function (cell) {
                    //         this.data(i++);
                    //     });
                    // }).draw();



                    // setTimeout(function () {
                    //     table.columns.adjust().draw();
                    // }, 300);


                }

            });



            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table9.columns.adjust().draw();
                }, 300);
            });


        };




        var table10;

        function retrive_other_separated_employee() {
            $('#employees_other_updated_status').DataTable().destroy();
            table10 = $('#employees_other_updated_status').DataTable({
                // "autoWidth": false,
                "pageLength": 100,
                "scrollX": true,
                "ordering": true,
                "order": [0, 'DESC'],
                "scrollY": "450px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                "ajax": {
                    url: "retrive_other_updated_status_emp", // Ajax request
                    type: "get",
                    data: data,
                },


                "columns": [{
                        "data": "id",
                        "title": "ID",

                    },
                    {
                        "data": "emp_code",
                        "title": "Emp ID",

                    },
                    {
                        "data": "full_name",
                        "title": "Name"
                    },

                    {
                        "data": "mobile_number",
                        "title": "Mobile Number"
                    },

                    {
                        "data": "department",
                        "title": "Dept"
                    },

                    {
                        "data": "division",
                        "title": "Division",


                    },
                    {
                        "data": "reference_location",
                        "title": "Location",


                    },
                    {
                        "data": "designation",
                        "title": "Designation",


                    },
                    {
                        "data": "date_of_join",
                        "title": "DOJ",
                        "className": "no-break",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }


                    },
                    {
                        "data": "separation_mode",
                        "title": "Status",
                    },
                    {
                        data: "id",
                        render: function(data, full, row) {
                            var emp_code = row['emp_code'];
                            var emp_photo = row['emp_photo'];
                            var full_name = row['full_name'];
                            var designation = row['designation'];

                            var department = row['department'];
                            var division = row['division'];
                            var marital_status = row['marital_status'];
                            var status_visible = row['status_visible'];

                            return '<div class="buttons-center">' +
                                '<button id="previous_button" data-bs-toggle="modal" data-bs-target="#ExtralargeModal" onclick="view_history_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">History</button> ' +
                                '<button id="reset_btn" data-bs-toggle="modal" data-bs-target="#ExtralargeModal3" onclick="view_update_employee_master(\'' +
                                emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">Update</button>' +

                                (status_visible == 1 ? '' :
                                    '<button id="third_button" data-bs-toggle="modal" data-bs-target="#ExtralargeEdit" onclick="edit_employee_details(\'' + emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                    designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn"><i class="fa fa-edit"></i></button>'
                                ) +

                                '</div>';


                        }
                    }


                ],

                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "orderable": true,
                        "className": "dt-center",
                        "searching": true,
                        "visible": false
                    }, // data alignments  
                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center",
                    }



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#home-tab_active_staff').on('click', function() {
                        setTimeout(function() {
                            table10.columns.adjust().draw();
                        }, 300);
                    })



                }

            });



            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    table10.columns.adjust().draw();
                }, 300);
            });


        };








        var table_pending;

        function load_salary_pending_hr_l1_l2(view_pending) {
            // console.log(pending_salary);return;

            $('#view_recent_history_data').DataTable().destroy();
            table_pending = $('#view_recent_history_data').DataTable({
                "scrollX": true,
                data: view_pending,
                // dom: 'Blfrtip',
                "scrollY": "450px",
                // "order": [0, 'DESC'],
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,

                "columns": [{
                        "data": "id",
                        "title": "id"
                    },
                    {
                        "data": "emp_code",
                        "title": "Emp Code"
                    },
                    {
                        "data": "payable_date",
                        "title": "Date",
                        "className": "no-break",
                        "width": "100px",
                        "render": function(data, type, row) {
                            var dateObj = new Date(data);
                            var day = dateObj.getDate();
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear().toString().slice(-2);

                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }
                    },
                    {
                        "data": "salary_basic",
                        "title": "Basic"
                    },
                    {
                        "data": "salary_points",
                        "title": "Point"
                    },
                    {
                        "data": "point_value",
                        "title": "Pnt Value"
                    },
                    {
                        "data": "pf",
                        "title": "PF"
                    },
                    {
                        "data": "esi",
                        "title": "ESI"
                    },
                    {
                        "data": "other_allowance",
                        "title": "Others"
                    },
                    {
                        "data": "type_of_increment",
                        "title": "Inc Type"
                    },
                    {
                        "data": "total_salary",
                        "title": "CTC"
                    },
                    {
                        "data": "designation_name",
                        "title": "Designation Name",
                        "className": "no-break",
                    },
                    {
                        "data": "applicable_date",
                        "title": "Effect From",
                        "className": "no-break",
                        "width": "100px",
                        "render": function(data, type, row) {
                            var dateObj = new Date(data);
                            var day = dateObj.getDate();
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();

                            // var year = dateObj.getFullYear().toString().slice(-2);

                            if (day < 10) {
                                day = '0' + day;
                            }

                            return monthNames[monthIndex] + '-' + year;
                        }
                    },


                    {
                        "data": "approver_name_hr",
                        "title": " HR name",
                        "className": "no-break",

                    },

                    // {
                    //     "data": "salary_history",
                    //     "title": "History",
                    //     render: function(data, type, row, meta) {
                    //         if (data) {
                    //             return `<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark_recent_tab_data('${encodeURIComponent(data).replace(/'/g, '%27').replace(/"/g, '%22')}')"> <i class="fas fa-eye"></i></button>`;
                    //         } else {
                    //             return '';
                    //         }
                    //     }
                    // },
                    {
                        "data": "notes_hr",
                        "title": "HR Notes",
                        render: function(data, type, row, meta) {
                            if (data) {
                                return `<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark_recent_tab_data('${encodeURIComponent(data).replace(/'/g, '%27').replace(/"/g, '%22')}')"> <i class="fas fa-eye"></i></button>`;
                            } else {
                                return '';
                            }
                        }
                    },
                    {
                        "data": "is_approved_l1",
                        "title": "Result L1",
                        "className": "no-break",
                        "render": function(data, type, row) {
                            var approved_by_l1 = row['approved_by_l1'];

                            if (data === null && approved_by_l1 === null) {
                                return '';
                            } else if (data == 1) {
                                return '<span style="color:green;">&#10004;</span>'; // Green ✅
                            } else if (data == 0) {
                                return '<span style="color:red;">&#10008;</span>'; // Red ❌
                            }
                        }
                    },

                    {
                        "data": "approver_name_1",
                        "title": "L1",
                        "className": "no-break",
                    },
                    {
                        "data": "approved_by_l1_date",
                        "title": "Decision Date L1",
                        "render": function(data, type, row) {
                            if (data) {

                                var dateObj = new Date(data);
                                var day = dateObj.getDate();
                                var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                                var monthIndex = dateObj.getMonth();
                                var year = dateObj.getFullYear().toString().slice(-2);

                                if (day < 10) {
                                    day = '0' + day;
                                }

                                return day + '-' + monthNames[monthIndex] + '-' + year;
                            } else {
                                return '';
                            }


                        }

                    },
                    {
                        "data": "notes_l1",
                        "title": "L1 Notes",
                        render: function(data, type, row, meta) {
                            if (data) {
                                return `<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark_recent_tab_data('${encodeURIComponent(data).replace(/'/g, '%27').replace(/"/g, '%22')}')"> <i class="fas fa-eye"></i></button>`;
                            } else {
                                return '';
                            }
                        }
                    },

                    {
                        "data": "is_approved_l2",
                        "title": "Result L2",
                        "className": "no-break",
                        "render": function(data, type, row) {
                            var approved_by_l2 = row['approved_by_l2'];
                            if (data === null && approved_by_l2 === null) {
                                return '';
                            } else if (data == 1) {
                                return '<span style="color:green;">&#10004;</span>'; // Green ✅
                            } else if (data == 0) {
                                return '<span style="color:red;">&#10008;</span>'; // Red ❌
                            }
                        }
                    },

                    {
                        "data": "approver_name_2",
                        "title": "L2",
                        "className": "no-break",
                    },
                    {
                        "data": "approved_by_l2_date",
                        "title": "Decision Date L2",
                        "render": function(data, type, row) {
                            if (data) {

                                var dateObj = new Date(data);
                                var day = dateObj.getDate();
                                var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                                var monthIndex = dateObj.getMonth();
                                var year = dateObj.getFullYear().toString().slice(-2);

                                if (day < 10) {
                                    day = '0' + day;
                                }

                                return day + '-' + monthNames[monthIndex] + '-' + year;
                            } else {
                                return '';
                            }


                        }

                    },
                    {
                        "data": "notes_l2",
                        "title": "L2 Notes",
                        render: function(data, type, row, meta) {
                            if (data) {
                                return `<button type="button" class="btn btn-primary custom-maroon-btn" onclick="salary_remark_recent_tab_data('${encodeURIComponent(data).replace(/'/g, '%27').replace(/"/g, '%22')}')"> <i class="fas fa-eye"></i></button>`;
                            } else {
                                return '';
                            }
                        }
                    },




                ],
                // buttons: [{
                //     extend: 'excelHtml5',
                //     text: '<i class="fas fa-file-excel" title="Employee_details"></i>',
                //     titleAttr: 'Excel',
                //     filename: function () {
                //         var current_date = new Date();
                //         var months = [
                //             "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                //         ];
                //         var formatted_date = current_date.getDate() + '-' +
                //             months[current_date.getMonth()] + '-' +
                //             current_date.getFullYear();
                //         return 'Salary_Details_' + formatted_date;
                //     }
                // }],


                columnDefs: [

                    {
                        "width": "1%",
                        "targets": [0],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "2%",
                        "targets": [1],
                        "className": "dt-center",
                        "visible": false
                    },
                    {
                        "width": "2%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "17",
                        "targets": [9],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [10],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [11],
                        "className": "dt-center"
                    },
                    {
                        "width": "17%",
                        "targets": [12],
                        "className": "dt-center"
                    },
                    {
                        "width": "17%",
                        "targets": [13],
                        "className": "dt-center"
                    },
                    {
                        "width": "17%",
                        "targets": [14],
                        "className": "dt-center"
                    },
                    {
                        "width": "17%",
                        "targets": [15],
                        "className": "dt-center"
                    },
                    {
                        "width": "17%",
                        "targets": [16],
                        "className": "dt-center"
                    },
                    {
                        "width": "17%",
                        "targets": [17],
                        "className": "dt-center"
                    },

                    {
                        "width": "2%",
                        "targets": [18],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [19],
                        "className": "dt-center"
                    },

                    {
                        "width": "17%",
                        "targets": [20],
                        "className": "dt-center"
                    },

                    {
                        "width": "2%",
                        "targets": [21],
                        "className": "dt-center"
                    },
                    {
                        "width": "2%",
                        "targets": [22],
                        "className": "dt-center"
                    }



                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#update_recent_history').on('click', function() {
                        setTimeout(function() {
                            table_pending.columns.adjust().draw();
                        }, 300);
                    })
                }

            });


        };


        function salary_remark_recent_tab_data(data) {
            var decodedData = decodeURIComponent(data);
            // console.log(decodedData);
            decodedData = decodedData.replace(/\\'/g, "'").replace(/\\"/g, '"');
            // console.log(decodedData);
            var secondModal = new bootstrap.Modal(document.getElementById('recent_tab_remark_employee_details'));
            secondModal.show();
            if (decodedData == 'null') {
                $('#recent_tabs_history_salary_remark').val('');
            } else {
                $('#recent_tabs_history_salary_remark').val(decodedData);

            }

        }


        function openAllPreviousSalary() {

            var secondModal = new bootstrap.Modal(document.getElementById('open_all_previous_salary_history'));
            secondModal.show();


        }




        var all_data;
        // 
        function retrive_all_employee_data() {
            $('#all_employee_data').DataTable().destroy();
            all_data = $('#all_employee_data').DataTable({
                // "autoWidth": false,
                "pageLength": 100,
                "scrollX": true,
                "ordering": true,
                "order": [0, 'ASC'],
                "scrollY": "450px",
                "scrollX": true,
                "scrollCollapse": true,
                "bPaginate": false,
                "responsive": true,
                "ajax": {
                    url: "retrive_all_employee_details", // Ajax request
                    type: "get",
                    data: data,
                },


                "columns": [{
                        "data": "id",
                        "title": "ID",

                    },
                    {
                        "data": "emp_code",
                        "title": "Emp ID",

                    },
                    {
                        "data": "full_name",
                        "title": "Name"
                    },

                    {
                        "data": "mobile_number",
                        "title": "Mobile Number"
                    },

                    {
                        "data": "department",
                        "title": "Dept"
                    },

                    {
                        "data": "division",
                        "title": "Division",


                    },
                    {
                        "data": "reference_location",
                        "title": "Location",


                    },
                    {
                        "data": "designation",
                        "title": "Designation",


                    },
                    {
                        "data": "employee_status",
                        "title": "Status",
                    },
                    {
                        "data": "date_of_join",
                        "title": "DOJ",
                        "className": "no-break",
                        "render": function(data, type, row) {

                            var dateObj = new Date(data);
                            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            var day = dateObj.getDate();
                            var monthIndex = dateObj.getMonth();
                            var year = dateObj.getFullYear();


                            if (day < 10) {
                                day = '0' + day;
                            }

                            return day + '-' + monthNames[monthIndex] + '-' + year;
                        }


                    },
                    {
                        data: "id",
                        render: function(data, full, row) {
                            var emp_code = row['emp_code'];
                            var emp_photo = row['emp_photo'];
                            var full_name = row['full_name'];
                            var designation = row['designation'];

                            var department = row['department'];
                            var division = row['division'];
                            var marital_status = row['marital_status'];
                            var status_visible = row['status_visible'];

                            var mobile_number = row['mobile_number'];
                            var location = row['reference_location'];


                            var update_separation_status = row['update_separation_status'];
                            var update_on_notice_status = row['update_on_notice_status'];
                            var update_long_leave_status = row['update_long_leave_status'];
                            var update_other_status = row['update_other_status'];

                            if (update_separation_status == 1) {
                                return '<div class="buttons-center2">' +
                                    '<button id="previous_button" data-bs-toggle="modal" data-bs-target="#left_staff_history" onclick="left_staff_history(\'' +
                                    emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' + designation + '\',\'' + department + '\',\'' + division + '\')" class="btn btn-primary custom-maroon-btn">History</button>' +
                                    '</div>';

                            } else {

                                return '<div class="buttons-center">' +
                                    '<button id="previous_button" data-bs-toggle="modal" data-bs-target="#ExtralargeModal" onclick="view_history_employee_master(\'' +
                                    emp_code + '\',\'' + emp_photo + '\',\'' + full_name + '\',\'' +
                                    designation + '\',\'' + department + '\',\'' + division + '\',\'' + update_separation_status + '\',\'' + update_on_notice_status + '\',\'' + update_long_leave_status + '\',\'' + update_other_status + '\')" class="btn btn-primary custom-maroon-btn">History</button>' +
                                    '</div>';
                            }


                        },
                        "title": "Action",
                    }



                ],

                columnDefs: [{
                        "width": "5%",
                        "targets": [0],
                        "orderable": true,
                        "className": "dt-center",
                        "searching": true,
                        "visible": false
                    }, // data alignments  
                    {
                        "width": "5%",
                        "targets": [1],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [2],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [3],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [4],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [5],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [6],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [7],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [8],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [9],
                        "className": "dt-center"
                    },
                    {
                        "width": "5%",
                        "targets": [10],
                        "className": "dt-center"
                    },





                ],

                initComplete: function() {
                    $("#pageloader").fadeOut();

                    $('#home-tab_all_employees').on('click', function() {
                        setTimeout(function() {
                            all_data.columns.adjust().draw();
                        }, 300);
                    })


                    setTimeout(function() {
                        all_data.columns.adjust().draw();
                    }, 300);

                }

            });



            $(".toggle-sidebar-btn").click(function() {
                setTimeout(function() {
                    all_data.columns.adjust().draw();
                }, 300);
            });
        };
    </script>
    {{--
    <link rel='stylesheet' href='https://harvesthq.github.io/chosen/chosen.css'>
    <script src='//harvesthq.github.io/chosen/chosen.jquery.js'></script> --}}
</body>

</html>