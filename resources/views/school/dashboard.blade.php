@extends('school.layouts.app')


@section('content')
<style>
    #main{ 
        display: none;
    }
    
    .ed-inputs input {
        background: #004D67;
    } 
    
    .cir-img img {
        width: 100%;
    }
    
    .eastGreen-background{
        height: unset;
    }
    
    .fundraising_closes_times .timer_mz .timer .circle .count {
        top: 20px;
        left: 25px;
        right: 25px;
    }
    
    .manage-pr-top .tb-h{
        color: #f8ef21;
        line-height: normal;
        font-family: "FatFrank1";
        font-size: 50px;
        text-transform: uppercase;
        -webkit-text-stroke: 9px black;
        paint-order: stroke fill;
        margin-top: 30px;
        margin-bottom: 10px;
        text-align: center;
    }
    
    .manage-pr-top .tb-p {
        font-weight: 700;
        font-size: 19px;
        line-height: 28px;
        color: #262626;
        text-align: center;
        padding: 25px 25px;
        background: #ffffff29;
        box-shadow: 0px 0px 8px 2px #6060608f;
        border-radius: 15px;
        margin: 15px 70px;s: 15px;
        outline: 0;
    }
    
    .reports-tb-h{
        color: #f8ef21;
        line-height: normal;
        font-family: "FatFrank1";
        font-size: 50px;
        text-transform: uppercase;
        -webkit-text-stroke: 9px black;
        paint-order: stroke fill;
        margin-top: 30px;
        margin-bottom: 10px;
        text-align: center;
    }
    
    .suh-report-row{
        border: 2px solid #fff;
        padding: 10px 15px;
        border-radius: 15px;
        background-color: #441E52;
        color: #fff;
        margin: 0;
    }
    
    .suh-report-row .col-md-3 label{
        color: #fff;
        margin-bottom: 5px;
    }
    .suh-report-row .col-md-3 select option{
        background: #fff;
    }
    
    #myTable_wrapper,
    #myTable2_wrapper {
        /*border: 3px solid #e0e0e0;*/
        border-radius: 5px;
        padding: 10px 15px;
        background: #fff;
    }
    
    .dt-buttons button{
        background: linear-gradient(to bottom, rgba(230, 230, 230, 0.1) 0%, rgba(0, 0, 0, 0.1) 100%);
        padding: 5px 10px;
    }
    
    .dt-buttons button span{
        font-weight: 700;
    }
    
    .dataTables_filter label{
        margin-bottom: 10px;
    }

    table.dataTable tbody tr:nth-child(even) {
        background-color: #e7e4e687;
        color: #000000;
    }
    
    table.dataTable tbody tr td {
        text-align: center;
        font-weight: 600;
    }
    
    .dataTables_info{
        font-weight: 600;
    }
    
    .dataTables_wrapper .dataTables_paginate .paginate_button{
        color: #000 !important;
        font-weight: 600;
    }
    
    #myTable tbody tr td a.btn-primary{
        background: #000000;
        border-color: #000000;
        border-radius: 20px;
        padding: 5px 12px;
    }
    
    .fund-social a svg {
        height: 65px;
        width: 65px;
    }
    
    .modal-content{
        background: #F32085;
        background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/backgrounds/reset.png);
        background-repeat: no-repeat;
        background-size: 100% 100%;
        padding: 0 20px;
    }
    
    .modal-title{
        font-family: "Have Heart Two";
        color: #fff;
        letter-spacing: 0.1rem;
        line-height: 35px;
        font-size: 75px;
        position: relative;
        top: -25px;
    }
    
    .pageid-popup-box {
        padding: 0 25px;
    }
    
    .pageid-popup-box label{
        color: #fff;
    }
    
    .modal-footer {
        justify-content: center;
        border-top: 0px;
        
    }
    
    input#fundraising_goal_input {
        background: #3b2552;
        border: 1px solid #fff;
        border-radius: 50px;
        padding: 0px 10px;
        color: #fff;
    }
    
    .modal-footer button{
        padding: 5px 40px;
        background: #03aad6;
        font-size: 16px;
        color: white;
        border: 1px solid transparent;
        border-radius: 50px;
        font-family: FatFrank3;
        font-weight: 700;
        margin-top: 15px;
        box-shadow: 0px 3px 0px 0px #006985;
    }
    
    .modal-footer button:hover{
        box-shadow: 0px 3px 0px 0px #03aad6;
    }
    .lineGreen,
    .linePink,
    .lineBlue,
    .linePurple,
    .lineYellow{
        width: 100%;
    }

    .dropdown-select {
        font-family: sans-serif;
        width: 100%;
        border: 1px solid white;
        border-radius: 50px;
        background: #3b2552;
        padding: 11px 20px;
        color: #fff;
        font-weight: 400;
        font-size: 17px;
    }

    select option {
        background-color: #3b2552;
    }
    .suh-btn-sponsor{
        padding: 10px 25px 8px;
    }
    .suh-btn-sponsor:hover{
        box-shadow: 0px 3px 0px #f32085;
        padding: 10px 25px 8px;
    }
</style>

<!--New Dashboard Css-->
<style>
    header,
    .header-bottom,
    footer{
        display: none;
    }

    .sidebar-brand {
        position: relative;
        text-align: center;
        margin-bottom: 10px;
    }

    .sidebar-brand img {
        width: 80%;
    }

    .sch-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        padding: 8px 0 9px;
        width: calc(100% - 285px);
        width: calc(100% - 0px);
        top: 0;
        z-index: 90;
        background: #fff;
        transition: width 800ms;
        height: 68px;
        margin-bottom: 30px;
    }

    .sch-header .side-twobtns {
        display: flex;
        justify-content: end;
        align-items: center;
        gap: 20px;
        margin-right: 20px;
    }

    .side-twobtns .logOut-btn {
        position: relative;
        vertical-align: middle;
        border-radius: 50px;
        border: 2px solid #8abe44;
        background-color: #8abe44;
        box-shadow: 0px 3px 0px 1px #557829;
        font-size: 17px;
        color: #fff !important;
        font-family: "Open Sans", sans-serif;
        font-weight: 700;
        cursor: pointer;
        width: 130px;
        transition: 0.2s;
        text-align: center;
        padding: 5px 10px;
    }

    .side-twobtns .logOut-btn:hover {
        box-shadow: 0px 3px 0px 1px #8abe44;
    }

    .side-twobtns .shop-btn {
        position: relative;
        vertical-align: middle;
        border-radius: 50px;
        border: 2px solid #5c3869;
        background-color: #5c3869;
        box-shadow: 0px 3px 0px 1px rgb(0, 0, 0);
        font-size: 17px;
        color: #fff !important;
        font-family: "Open Sans", sans-serif;
        font-weight: 700;
        cursor: pointer;
        width: 130px;
        transition: 0.2s;
        text-align: center;
        padding: 5px 10px;
    }

    .side-twobtns .shop-btn:hover {
        box-shadow: 0px 3px 0px 1px #5c3869;
    }

    .header-title {
        display: flex;
        align-items: center;
        justify-content: space-evenly;
        margin-left: 20px;
    }

    .side-head {
        text-align: left;
        margin-left: 20px;
    }

    .side-head h2 {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 0;
    }

    .header-title label i {
        cursor: pointer;
    }

    #nav-toggle {
        display: none;
    }

    .sch-sideBar {
        width: 275px;
        color: #000;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        transition: all 0.3s ease;
        overflow-y: auto;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        z-index: 100;
        background: #ffffff;
        overflow-y: scroll;       
        scrollbar-width: thin;    
    }
    
    .sch-sideBar::-webkit-scrollbar {
      width: 6px;               
    }

    .sch-sideBar::-webkit-scrollbar-thumb {
      background: #444;
      border-radius: 5px;
    }

    /* Main section */
    .sch-main {
        margin-left: 275px;
        transition: all 0.3s ease;
        padding: 20px;
    }

    #nav-toggle:checked+.sch-sideBar {
        width: 48px;
        overflow: hidden;
    }
    
    /*#nav-toggle:checked+.sch-sideBar:hover{*/
    /*    width: 275px;*/
    /*}*/

    #nav-toggle:checked~.sch-main {
        margin-left: 40px;
    }

    #nav-toggle:checked+.sch-sideBar * {
        opacity: 1;
        /*pointer-events: none;*/
        transition: opacity 0.2s ease;
        white-space: nowrap;
    }

    @media (max-width: 992px) {

        .sch-sideBar {
            left: -250px;
            width: 250px;
        }

        .sch-main {
            margin-left: 0;
        }

        #nav-toggle:checked+.sch-sideBar {
            left: 0;
            width: 250px;
        }

        #nav-toggle:checked+.sch-sideBar * {
            opacity: 1;
            pointer-events: auto;
        }

        .sch-sideBar {
            position: fixed;
            top: 0;
            height: 100vh;
            z-index: 9999;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            overflow-x: hidden;
        }

        #nav-toggle:checked~.sch-main::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 999;
        }
    }

    @media (max-width: 992px) {
        #nav-toggle:checked~.graph-sec .sch-main::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 999;
        }
    }

    .side-nav button {
        display: block;
        width: 100%;
        border: none;
        padding: 15px 0px 15px 5px;
        text-align: left;
        font-size: 15px;
        color: #333;
        border-bottom: 1px solid #eee;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
        background: transparent;
        font-family: "Open Sans", sans-serif;
        font-weight: 800;
        white-space: nowrap;
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
    }
    
    .side-nav button:hover::after{
        content: '';
        position: absolute;
        width: 70px;
        height: 46px;
        background-color: #712d8b;
        border-radius: 30px;
        bottom: 3px;
        left: -30px;
        z-index: 0;
        border: 3px solid #ffffff;
    }
    
    .side-nav button.active::after{
        content: '';
        position: absolute;
        width: 70px;
        height: 46px;
        background-color: #010101;
        border-radius: 30px;
        bottom: 3px;
        left: -30px;
        z-index: 0;
        border: 3px solid #ffffff;
    }
    
    .side-nav button i{
        margin-right: 23px;
        font-size: 20px;
        position: relative;
        top: 2px;
        z-index: 1;
    }

    .side-nav button:hover {
        background: #f32085;
        color: #fff;
    }

    .grid-line1 {
        display: grid;
        grid-template-columns: 2fr 2fr 2fr;
        gap: 20px;
    }

    .grid-line2 {
        display: grid;
        grid-template-columns: 2fr 2fr;
        gap: 20px;
    }

    .grid-line3 {
        display: grid;
        grid-template-columns: 40% 30% 30%; 
        grid-auto-rows: auto; 
        gap: 20px;
    }
    
    /*.grid-line3 { */
    /*    display: grid; */
    /*    grid-template-columns: repeat(2, 1fr); */
    /*    grid-template-rows: auto auto; gap: 20px; */
    /*}*/
    
    /*.c1 { */
    /*    grid-column: 1/3; */
    /*} */
    /*.c2 { */
    /*    grid-column: 1;*/
    /*} */
    /*.c3 { */
    /*    grid-column: 2; */
    /*}*/
    
    .container-fluid.cf-cont{
        padding: 0;
    }
    
    .grid-line3 {
      display: grid;
      grid-template-columns: 40% 30% 30%;
      grid-auto-rows: auto;
      gap: 10px;
      margin: 20px 20px 0 0px;
    }
    
    .c1 {
      grid-column: 1;
    }
    .c2 {
      grid-column: 2;
    }
    .c3 {
      grid-column: 3;
    }
    
    .merch-card{
        margin-top: 20px;
    }
    
    .pr-text {
        padding-left: 20px;
    }
    
    .pr-heading h1 {
        font-size: 45px;
    }
    
    .pr-p p{
        font-weight: 600;
        font-size: 19px;
        line-height: 28px;
        color: #262626;
    }
    
    .pr-btn button {
        padding: 10px 55px;
        width: 100%;
        background: #03aad6;
        border: 1px solid #575151;
        margin-top: 30px;
    }
    
    .pr-btn button:hover {
        border: 1px solid #fff;
    }
    
    .merchandise-sec{
        padding: 0;
    }
    
    .product-center_img,
    .pr-div{
        pointer-events: none;
        user-select: none;   
        -webkit-user-drag: none;
    }
    
    .product-center_img img{
        padding-top: 0 !important;
    }
    
    .pr-pink-b {
        background: transparent;
        background-size: unset;
        padding: unset;
        height: unset;
        width: unset;
    }
    
    .EventControl-sec {
        padding: 0;
    }
    
    .event-details,
    .control-panels{
        background: transparent;
        height: 400px;
        background-size: unset;
        width: unset;
        padding: unset;
        margin-top: 0;
        border-radius: 20px;
        /*border-top: 7px solid #03aad6;*/
        /*border-bottom: 7px solid #03aad6;*/
        margin: 25px 0;
        /*box-shadow: 0px 0px 7px 3px #bfbfbf6e;*/
    }
    
    .ed-h h1 {
        margin-top: 0px;
        border-bottom: 0;
    }
    
    .cp-h h1 {
        margin-top: 0px;
        border-bottom: 0;
    }
    
    .ed-flex button {
        width: 265px;
        padding: 0 8px;
    }
    
    .ed-flex input{
        padding: 0 8px;
    }
        
    .ed-inputs,
    .cp-inputs{
        margin-top: 60px;
    }

    @media (max-width: 992px) {
        .grid-line1 {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 600px) {
        .grid-line1 {
            grid-template-columns: 1fr;
        }
    }

    .card {
        background: #ffffff;
        box-shadow: 0px 0px 7px 3px #bfbfbf6e;
        border-radius: 20px !important;
        padding: 20px 17px 20px;
        border: 0;
    }

    .card-heading {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .card-heading h2{
        text-transform: uppercase;
        font-weight: 600;
        font-size: 2rem;
    }

    .icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f1f1;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        font-size: 28px;
        margin-right: 15px;
        position: relative;
        top: -5px;
    }

    .leaderboard {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .leaderboard-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f5f5f5;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 14px;
    }

    .leaderboard-item span {
        font-weight: 600;
    }

    .goal {
        margin: 10px 0;
        color: #555;
        font-size: 14px;
    }

    canvas {
        width: 100% !important;
        height: 270px !important;
    }

    .total {
        text-align: right;
        font-weight: bold;
        font-size: 20px;
        background: #000;
        color: #fff;
        padding: 6px 12px;
        border-radius: 8px;
        display: inline-block;
    }

    .cs-dFlex {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }

    .cl-dFlex {
        display: block;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-top: 35px;
    }

    .days-name {
        width: 35%;
        display: flex;
        flex-direction: column;
    }

    .days-name span {
        font-size: 18px;
    }

    .donut-canva {
        /*width: 65%;*/
        width: 90%;
    }

    .cl-text {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 35px;
    }
    
    .cl-text h4{
         font-size: 30px;
         font-weight: 700;
    }

    .leaderboard {
        width: 100%;
    }
    
    .sp-left .cl-dFlex{
        margin-bottom: 20px;
    }

    #individual-leaderboard {
        width: 100%;
    }

    .fundraising-section {
        background: #ffffff;
        box-shadow: 0px 0px 7px 3px #bfbfbf6e;
        border-radius: 20px;
        padding: 20px 17px 20px;
    }

    .fundraising-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .fundraising-header h2 {
        font-size: 2rem;
        margin: 0;
    }

    .fundraising-total {
        background: #000;
        color: #fff;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 700;
    }

    .fundraising-bars {
        display: flex;
        flex-direction: column;
        gap: 12px;
        width: 100%;
    }

    .fundraising-bar {
        position: relative;
        height: 40px;
        background: #f3f3f3;
        border-radius: 6px;
        overflow: hidden;
    }

    .bar-fill {
        height: 100%;
        width: 0%;
        transition: width 1.6s ease-out;
        border-radius: 6px;
    }

    .bar-label,
    .bar-value {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        font-weight: 600;
    }

    .bar-label {
        left: 10px;
    }

    .bar-value {
        right: 10px;
        font-weight: 700;
    }

    .side-nav {
        display: flex;
        align-items: center;
        flex-direction: column;
    }

    .sch-nav {
        background: #ffffff;
        box-shadow: 0px 0px 7px 3px #bfbfbf6e;
        border-radius: 20px;
        padding: 20px 20px;
        margin-bottom: 20px;
    }

    .data-box {
        text-align: center;
    }

    .data-box h2 {
        font-size: 22px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .data-icon {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 20px 15px 0;
    }

    .data-icon h2 {
        font-size: 50px;
        font-weight: 700;
        color: #f32085;
        font-family: 'Montserrat';
    }

    .data-icon i {
        font-size: 35px;
        color: #644783;
    }
    
    .bar .progress {
        border: 2px solid #000;
    }
    
    .bar-flex span {
        font-family: Jelle;
        font-weight: 400;
        text-transform: uppercase;
        white-space: nowrap;
        font-size: 15px;
        color: #000000;
    }
    
    .side-nav button.active {
      background: #f32085;
      color: #fff;
      font-weight: 600;
    }
    
    .click-divs {
      display: none;
    }
    
    .click-divs.active {
      display: block;
    }

    
    .owl-form label, .owl-form-row label {
       color: black;
       font-size: 18px;
       text-transform: uppercase;
       font-weight: 700;
       font-family: FatFrank3;
       }
       
    .eastGreen-btns {
           text-align: center;
           margin: 60px 0 10px;
       }
       
        .eastGreen-btns2 {
           margin: 30px 0 10px;
       }
       
       .eastGreen-btns a:nth-child(1){
           padding: 9px 40px;
           font-size: 15px;
       }
       
       .sp-box {
           background: #ffffff;
           box-shadow: 0px 0px 7px 3px #bfbfbf6e;
           border-radius: 20px !important;
           padding: 20px 17px 20px;
           border: 0;
           border-top: 7px solid #5c3869;
           border-bottom: 7px solid #5c3869;
       }
       
       .sp-school-content {
           display: grid;
           grid-template-columns: 60% 40%;
           width: 100%;
       }

       .sp-TextLogo {
           display: flex;
           align-items: center;
           justify-content: center;
           width: 100%;
       }
       
       .sp-school-logo {
           flex: 25%;
           text-align: right;
       }
       
       .sp-school-logo img{
           width: 35%;
       }
       
       .sp-school-h {
           flex: 75%;
       }
       
       .sp-school-h h1{
           color: #f8ef21;
           line-height: normal;
           font-family: "FatFrank1";
           font-size: 45px;
           text-transform: uppercase;
           -webkit-text-stroke: 9px black;
           paint-order: stroke fill;
           margin-top: 30px;
           margin-bottom: 10px;
           margin-left: 15px;
       }
       
       .sp-left {
           padding-top: 30px;
       }
       
       .sp-left-p {
           background: #5c3869;
           border-radius: 20px;
       }
       
       .sp-left-p p{
           font-family: Open Sans;
           font-weight: 700;
           font-size: 17px;
           line-height: 28px;
           text-align: center;
           color: #fff;
           padding: 10px 50px;
       }
       
       .sp-threebtns {
           display: flex;
           align-items: center;
           justify-content: center;
           gap: 15px;
           margin: 12px 0;
       }
       
       .sp-threebtns button {
           background: #5c3869;
           color: #fff;
           border-radius: 50px;
           border: 0;
           padding: 0px 15px;
           width: 210px;
           font-size: 13px;
           height: 48px;
           line-height: normal;
           font-family: Open Sans;
           font-weight: 700;
       }
       
       .Psponsor-flex {
           margin: 10px 15px;
       }
       
       .Psponsor-flex input:nth-child(1){
          padding: 9px 6px;
          font-size: 14px;
          margin: 0;
       }
      
       .Psponsor-flex input:nth-child(2){
          padding: 9px 6px;
          font-size: 14px;
          margin: 0;
       }

       .Psponsor-back{
           background-image: unset;
           height: unset;
           background-repeat: unset;
           background-size: unset;
           margin-top: unset;
           background: #ffffff;
           box-shadow: 0px 0px 7px 3px #bfbfbf6e;
           border-radius: 20px !important;
           padding: 20px 17px 20px;
           border: 0;
           border-top: 7px solid #f32085;
           border-bottom: 7px solid #f32085;
       }
       
       .eastGreen-background{
           background-image: unset;
           height: unset;
           background-repeat: unset;
           background-size: unset;
           margin-top: unset;
           background: #ffffff;
           box-shadow: 0px 0px 7px 3px #bfbfbf6e;
           border-radius: 20px !important;
           padding: 20px 17px 20px;
           border: 0;
           border-top: 7px solid #5c3869;
           border-bottom: 7px solid #5c3869;
       }
       
       .big-image-down {
            color: #8abe44;
        }
       
       .ps-heading h1 {
           font-size: 45px;
           font-family: 'Fatfrank3';
           color: #000000;
           letter-spacing: unset;
           line-height: normal;
           font-weight: 800;
           text-align: center;
       }
       
       .ps-inputs {
           margin-top: 35px;
       }
       
       .suh-report-row{
           background: transparent;
       }
       
       .suh-report-row .suh-reports-col{
           background: #ffffff;
           box-shadow: 1px -1px 5px 3px #bfbfbf9c;
           border-radius: 20px !important;
           padding: 20px 17px 20px;
           border: 0;
           display: flex;
           flex-direction: column;
           align-items: center;
           justify-content: center;
       }
       
       .suh-reports-col label{
            font-size: 22px;
            text-transform: uppercase;
            margin-bottom: 10px;
       }
       
       .suh-reports-col select option {
           background-color: #7ccfe4;
           color: #000;
       }
        
        .dt-buttons button {
            font-size: 20px;
            padding: 4px 20px 6px;
            border-radius: 8px;
            width: 100px;
            background: #7ccfe4;
            border: 1px solid #fff;
            box-shadow: 1px 2px 2px 1px #777777ba;
            margin: 0 5px;
            transition: .2s ease;
        }
        
        .dt-buttons button:hover {
            box-shadow: 0px 0px 0px 0px transparent;
        }
        
        .dataTables_wrapper .dataTables_filter input{
            border: 0 !important;
            border-radius: 0 !important;
            padding: 5px;
            background-color: transparent;
            color: inherit;
            margin-left: 10px !important;
            border-bottom: 1px solid black !important;
            outline: 0 !important;
            position: relative;
            top: -10px;
        }
        
        .dataTables_wrapper .dataTables_filter input:active,
        .dataTables_wrapper .dataTables_filter input:focus{
            border: 0;
            outline: 0;
            border-radius: 0;
            padding: 5px;
            background-color: transparent;
            color: inherit;
            margin-left: 10px !important;
            border-bottom: 1px solid black;
        }
        
        .dataTables_filter label {
            margin-bottom: 10px;
            font-size: 20px;
        }

        #myTable2 th,
        #myTable2 td {
          /*white-space: nowrap;*/
        }
        
        th, td {
          padding: 10px;
          text-align: left;
        }
        
        th:last-child,
        td:last-child {
          border-right: none;
        }
        
        table.dataTable>thead>tr>th, table.dataTable>thead>tr>td
         {
            padding: 10px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.3);
            white-space: nowrap;
        }
        
        table thead tr th {
            background: #e6e6e6;
            color: #000000;
            vertical-align: middle;
            text-align: center !important;
            font-size: 17px;
        }
        
        table.dataTable tbody tr:nth-child(odd) {
            background-color: transparent;
            color: #000000;
        }
        
        table.dataTable tbody tr:nth-child(even) {
            background-color: #ffffff87;
            color: #000000;
        }
        
        #myTable_length label select option{
            background-color: #7ccfe4;
            color: #000;
        }
        
        #myTable2 tbody tr td{
            padding: 12px 10px !important;
        }

        #myTable thead tr th:last-child{
            background: #000 !important;
            color: #fff !important;
        }
        
        #myTable tbody tr td:last-child{
            background: #e1d4d4 !important;
        }
        
        #myTable tbody tr td:last-child button{
            color: #000 !important;
            text-decoration: none !important;
        }
        
        .RT-pink {
            background-image: unset;
            height: unset;
            background-repeat: unset;
            background-size: unset;
            margin-top: unset;
            background: #ffffff;
            box-shadow: 0px 0px 7px 3px #bfbfbf6e;
            border-radius: 20px !important;
            padding: 20px 17px 20px;
            border: 0;
            border-top: 7px solid #f32085;
            border-bottom: 7px solid #f32085;
        }
        
        .RT-h h1 {
             font-size: 45px;
             color: #000;
             letter-spacing: 0;
             line-height: unset;
             font-weight: 900;
             margin-top: 0px;
             border-bottom: 0;
             line-height: normal; 
             -webkit-text-stroke: unset!important; 
             paint-order: unset;
         }
         
         .res-pink-new {
           /*background-color: #f32085;*/
           /*padding: 30px 20px;*/
           /*border-radius: 50px;*/
            background: #ffffff;
            box-shadow: 0px 0px 7px 3px #bfbfbf6e;
            border-radius: 20px !important;
            padding: 20px 17px 20px;
            border: 0;
            border-top: 7px solid #5c3869;
            border-bottom: 7px solid #5c3869;
         }
         
         .new-res-h {
           text-align: center;
         }
         
         .new-res-h h1 {
           font-size: 50px;
           font-family: FatFrank3;
           color: #f8ef21;
           letter-spacing: 0.1rem;
           line-height: normal;
           -webkit-text-stroke: 7px #000000 !important;
           paint-order: stroke fill;
           font-weight: 900;
           text-transform: uppercase;
           margin-bottom: 30px;
         }
         
         .res-part {
           display: flex;
           justify-content: center;
           align-items: center;
           gap: 10px;
           margin-bottom: 20px;
         }
         
         .inp-btn {
           background-color: #441e52;
           background-color: #f32085;
           padding: 5px 0;
           border-radius: 40px;
           padding-left: 5px;
           padding-right: 5px;
           width: 310px;
           display: flex;
           justify-content: space-between;
         }
         
         .inp-btn input {
           background: transparent;
           outline: 0;
           border: 0;
           color: #fff;
           padding-left: 7px;
           padding-bottom: 3px;
           padding-top: 2px;
           width: 100%;
           text-transform: uppercase;
           font-weight: 500;
           font-size: 14px;
         }
         
         .inp-btn button {
           background: #03aad6;
           color: #ffffff;
           border: 0;
           border-radius: 15px;
           padding: 2px 10px;
           font-weight: 600;
           font-size: 15px;
         }

        .inp-btn button[disabled] {
            cursor: not-allowed;      
            background-color: #ccc;   
            color: #666;              
            pointer-events: none;     
        }
         
         .new-res-btn {
           text-align: center;
           margin: 30px 0 10px;
         }
         
         .new-res-btn button {
           background: #03aad6;
           font-size: 20px;
           padding: 5px 25px;
           border-radius: 40px;
           border: 0;
           font-family: FatFrank3;
           color: white;
           box-shadow: 0px 3px 0px #00556d;
         }
         
         .new-res-btn button:hover {
           box-shadow: 0px 3px 0px #0187ac;
         }
         
         .dropdown-section {
           width: 100%;
         }
         
         .db {
           width: 100%;
           justify-content: space-between;
         }
         
         .dc {
           list-style: none;
           padding-left: 0px;
           margin: 0;
           display: none;
           flex-direction: column;
           gap: 6px;
         }
         
         .dc li a {
           color: #644783;
           background: #ffffff;
           display: block;
           padding: 8px 0;
           transition: color 0.2s;
           font-size: 15px;
           border-bottom: 1px solid #eee;
           cursor: pointer;
           font-family: "Open Sans", sans-serif;
           font-weight: 800;
           padding-left: 38px;
           text-transform: uppercase;
         }
         
         .dc li a:hover {
           color: #fff;
           background: #644783;
         }
         
         .caret-icon {
           margin-left: auto;
           transition: transform 0.3s;
         }
         
        .hp-btn{
            position: relative;
            vertical-align: middle;
            border-radius: 50px;
            border: 2px solid #f32085;
            background-color: #f32085;
            box-shadow: 0px 3px 0px 1px #670735;
            font-size: 17px;
            color: #fff !important;
            font-family: "Open Sans", sans-serif;
            font-weight: 700;
            cursor: pointer;
            width: 130px;
            transition: 0.2s;
            text-align: center;
            padding: 5px 10px;
            text-transform: uppercase
        }
        
        .hp-btn:hover{
            box-shadow: 0px 3px 0px 1px #f32085;
        }
        
        .pr-imgs {
            display: flex;
            align-items: center;
            justify-content: right;
            gap: 100px;
        }
        
        .imgpr1 img {
            width: 70%;
        }
        
        /* new addition */
        .parti-new-box {
          display: grid;
          grid-template-columns: 25% 45% 30%;
          gap: 10px;
        }
        .box {
          background: lightgray;
          padding: 20px;
          text-align: center;
          border: 1px solid #999;
        }
        .gp-pink-text h1 {
          font-size: 50px;
          font-family: "Have Heart Two";
          color: white;
          letter-spacing: 0.1rem;
          line-height: 28px;
          font-weight: 400;
          text-align: center;
        }
        .gp-flex {
            margin: 0px 15px;
        }
        .gp-flex input:nth-child(1) {
          background: #004355;
          color: #fff;
          border: 0;
          outline: 0;
          border-top-left-radius: 40px;
          border-bottom-left-radius: 40px;
          padding: 7px 10px;
          font-size: 12px;
          text-align: center;
          font-family: OpenSans;
          width: 100%;
        }
        .gp-flex input:nth-child(2) {
          padding: 7px 10px;
          font-size: 12px;
          width: 100%;
        }
        .gp-btn {
            margin-bottom: 5px;
        }
        .parti-slider-img{
            text-align: center;
        }
        .parti-slider-img img{
            width: 100%;
        }
        .gp-green {
            padding: 25px 0 20px;
        }
        .gp-text p {
            font-size: 34px;
            line-height: 23px;
        }
        .gp-card-text h1 {
            font-size: 45px;
            line-height: 35px;
        }
        .gp-text h1 {
            font-family: Have Heart Two;
            color: white;
            letter-spacing: 0.1rem;
            font-weight: 400;
            text-align: center;
            font-size: 45px;
            line-height: 35px;
            margin-top: -20px;
            margin-bottom: 25px;
        }
        .gp-star {
            margin: 5px 0 10px;
        }
        .gp-star span img{
            width: 15%;
        }
        .gp-card-text h1 span {
            font-size: 25px;
        }
        .parti-btns {
            margin-top: 40px;
        }
        .parti-btns div{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .parti-btns div button{
            padding: 7px 10px;
            font-weight: 700;
            font-family: "Montserrat";
            font-size: 13px;
            background: #8abe44;
            border: 0;
            box-shadow: 1px 2px 1px #507025;
            border-radius: 50px;
            color: #fff;
            white-space: nowrap;
            width: 130px;
            text-align: center;
            margin-bottom: 10px;
        }
        .parti-btns div button:hover{
            box-shadow: 1px 2px 1px #8abe44;
        }
        .parti-btns div .fifth-btn{
            width: 100%;
            margin: 0 0px 10px;
        }
        .owl-form-label {
            margin-bottom: 8px;
            color: black;
            font-size: 18px;
            text-transform: uppercase;
            font-weight: 700;
            font-family: FatFrank3;
        }
        .owl-col input{
            border-radius: 30px;
            width: 100%;
            padding: 5px 15px;
            background-color: #3b2552;
            border: 1px solid white;
            color: #fff;
        }
        .parti-box .cl-dFlex .leaderboard .bar-box {
            width: 100%;
            margin: 0;
        }
        .new-parti-sec .card{
            box-shadow: 0px 0px 7px 3px #bfbfbf6e;
            border-radius: 20px !important;
            padding: 20px 17px 20px;
            border: 0;
            border-top: 7px solid #5c3869;
            border-bottom: 7px solid #5c3869;
        }
        .owl-form-control{
            padding: 5px 15px;
        }
        .c-dropdown.dropdown-select {
            font-family: sans-serif;
            width: 100%;
            border: 1px solid white;
            border-radius: 50px;
            background: #3b2552;
            padding: 5px 15px;
            color: #fff;
            font-weight: 400;
            font-size: 17px;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg fill='white' height='24' width='24' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;  
            background-size: 24px;
        }
        
        .showing-real-data {
            margin-top: 30px;
        }
        
        .the-four {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .tf-box .data {
           font-size: 32px;
           font-weight: 700;
           text-transform: uppercase;
           text-align: center;
           color: #f32085;
           font-family: 'Montserrat';
        }
        
        .tf-box {
            text-align: center;
            width: 180px;
            margin: 15px 0;
        }
        
        .tf-box h4 {
            font-size: 18px;
            font-weight: 600;
        }
        .top-h-and-icon{
            text-transform: uppercase;
            font-weight: 600;
            font-size: 30px;
            margin: 0;
            text-align: center;
        }
        
        .top-h-and-icon i{
            color: #644783;
        }
        
        .suh-fundraising_panel_heading {
            color: #000000;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 30px;
            font-family: 'Open Sans';
            line-height: normal;
            letter-spacing: normal;
            margin-bottom: 35px;
            padding-bottom: 0;
            border: 0;
        }

        .fundraising_closes_times .timer_mz .timer .circle .count {
            color: #000;
            font-size: 20px;
            top: 17px;
            left: 0px;
            right: 0px;
        }
        .fundraising_closes_times .timer_mz .timer .circle .count span:nth-child(1){
            color: #f32085;
        }
        .bar-p {
            text-align: center;
        }
        .bar-p p{
            font-weight: 500;
            font-size: 17px;
        }
        
        .fundraising_closes_times .timer_mz .timer .circle {
            position: relative;
            width: 90px;
            height: 90px;
            border: 2px solid grey;
            border-radius: 50px;
        }
        .fund-bar{
            margin-top: 30px;
            margin-bottom: 14px;
        }
        .parent-dash {
          display: grid;
          grid-template-columns: 100%; 
          margin: 12px 0 25px;
        }
        /*.top-list {*/
        /*  display: flex;*/
        /*  align-items: center;*/
        /*  gap: 15px;*/
        /*  justify-content: center;*/
        /*}*/
        .top-list{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        .top-btnList {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .td-box{
            width: 100%;
        }
        .top-data-part {
          background: white;
          padding: 0px 0px 10px;
          text-align: center;
          box-shadow: 0px 0px 5px 2px #46464626;
          border-radius: 15px;
          margin-bottom: 15px;
        }
        .top-data-part label {
          background: #e92e94;
          width: 100%;
          text-align: center;
          color: #fff;
          border-top-right-radius: 15px;
          border-top-left-radius: 15px;
          display: flex;
          align-items: anchor-center;
          justify-content: center;
          padding: 5px 8px 5px;
          font-size: 16px;
        }
        .top-data-part input{
          font-size: 15px;
          font-weight: 500;
          font-family: 'Open Sans';
          margin-bottom: 5px;
          margin-top: 7px;
          outline: 0;
          border: 0;
          text-align: center;
          width: 100%;
        }
        .top-data-btn {
          text-align: center;
          margin-top: 10px;
        }
        .top-data-btn a button {
            border-radius: 50px;
            border: 2px solid #5c3869;
            background-color: #5c3869;
            box-shadow: 0px 3px 0px 1px rgb(0, 0, 0);
            font-size: 12px;
            color: #fff;
            font-family: "Open Sans", sans-serif;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            text-align: center;
            padding: 5px 10px;
            margin-top: 8px;
            height: 45px;
            width: 170px;
            text-transform: uppercase;
        }
        .top-data-btn a button:hover {
            box-shadow: 0px 3px 0px 1px #5c3869;
        }
        .dashbaord-imgText {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }
        .dashbaord-imgText .cir-img {
            background: unset !important;
            border-radius: unset !important;
        }
        .dashbaord-imgText .cir-img img {
            width: 50%;
            border-radius: unset !important;
        }
        .dashbaord-imgText h1 {
            text-align: center;
            color: #f8ef21;
            line-height: normal;
            font-family: "FatFrank1";
            font-size: 45px;
            text-transform: uppercase;
            -webkit-text-stroke: 9px black;
            paint-order: stroke fill;
            margin-top: 30px;
            margin-bottom: 10px;
            margin-left: 15px;
            margin-bottom: 25px;
        }
        .with-barImg img{
            width: 80%;
        }
        /*.cE-box {*/
        /*  display: flex;*/
        /*  align-items: center;*/
        /*  justify-content: space-between;*/
        /*  gap: 15px;*/
        /*  margin-bottom: 15px;*/
        /*}*/
        
        .cE-div {
          display: flex;
          flex-direction: column;
          align-items: center;
          background: #ffffff;
          box-shadow: 0px 0px 7px 3px #bfbfbf6e;
          border-radius: 20px;
          padding: 20px 10px;
          margin-bottom: 20px;
          width: 100%;
          border-left: 4px solid #634583;
          height: 150px;
        }
        
        .cE-div label {
          font-size: 21px;
          width: 100%;
          text-align: center;
          margin: 0;
          color: #634583;
          padding: 0 10px;
          font-family: "Open Sans", sans-serif;
          font-weight: 800;
          height: 65px;
        }
        
        .cE-div span {
          width: 100%;
          border: 0;
          margin-top: 15px;
          text-align: center;
          border-radius: 50px;
          background: #e92e94;
          color: white;
          padding: 5px 0;
          font-weight: 700;
          font-size: 15px;
        }
        
        .campEvent-sec {
            padding: 20px 0 0;
        }
        .campEvent-sec .container-fluid{
            padding: 0;
        }
        .campEvent-h h1 {
            margin-bottom: 20px;
        }
        #section-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            font-family: Arial, sans-serif;
        }
        
        #section-pagination button {
            background-color: #F32085;
            color: #fff;
            border: none;
            padding: 8px 16px;
            font-size: 14px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        #section-pagination button:hover:not(:disabled) {
            background-color: #d11773;
        }
        
        #section-pagination button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        
        #section-page-info {
            font-weight: bold;
            font-size: 14px;
        }
        
        .dashboard-top-sec .container-fluid{
            padding: 0;
        }
        .gp-green {
            margin: unset;
        }
        .manage-profile-table{
            width:100%;
            overflow-x:auto;
            -webkit-overflow-scrolling: touch;
        }
        @media screen and (max-width: 475px){
            .campEvent-h h1 {
                font-size: 40px !important;
                -webkit-text-stroke: 5px black !important;
            }
        }
        
</style>

<!--New Dashboard Design-->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<input type="checkbox" id="nav-toggle">
<div class="sch-sideBar">
    <div class="sidebar-brand">
        <a href="{{ url('/') }}">
            <img src="https://initialdemo.com/colourBlast/public/frontend/assets/images/logo/Logo.png" alt="">
        </a>
    </div>
    <div class="side-nav">
        <button data-target="test1"><i class="fa-solid fa-tachometer-alt"></i>DASHBOARD</button>
         <div class="dropdown-section">
            <button class="db">
              <i class="fa-solid fa-file-lines pe-2"></i>PAGES
              <i class="fa-solid fa-caret-down caret-icon"></i>
            </button>
            <ul class="dc">
              <li><a href="{{ url('/profile_search/?id='.base64_encode($school->id))}}" >Profile Search</a></li>
              <li><a href="{{ url('/faq')}}" target="_blank">FAQ's</a></li>
              <li><a href="{{ url('/help-guide')}}" target="_blank">Help Guide</a></li>
              <li><a href="{{ url('/campaign_summary/?id='. base64_encode($school->id))}}" target="_blank">Campaign Summary</a></li>
              <li><a href="{{ url('/leader-board?id='.base64_encode($school->id))}}" target="_blank">Leader Board</a></li>
            </ul>
         </div>
        <button data-target="test2"><i class="fa-solid fa-tags"></i>MERCHANDISE</button>
        <button data-target="test3"><i class="fa-solid fa-chart-line"></i>REPORTS</button>
        <button data-target="test4"><i class="fa-solid fa-user-gear"></i>MANAGE PROFILES</button>
        <button data-target="test5"><i class="fa-solid fa-users"></i>PARTICIPANTS REGISTERED</button>
        <button data-target="test6"><i class="fa-solid fa-folder-open"></i>RESOURCES & TEMPLATES</button>
        <button data-target="test7"><i class="fa-solid fa-hand-holding-heart"></i>SPONSOR PAGE</button>
    </div>
</div>
<div class="sch-main">
    <div class="sch-header">
        <div class="header-title">
            <label for="nav-toggle">
                <i class="fa-solid fa-bars"></i>
            </label>
            <div class="side-head">
                <h2>{{ $event->event_name ?? "" }}  </h2>
            </div>
        </div>
        <!--<div class="side-twobtns">-->
        <!--    <a>LOGOUT</a>-->
        <!--    <a>SHOP</a>-->
        <!--</div>-->
        <div class="side-twobtns">
            <a href="{{ url('/') }}" class="hp-btn">Home Page</a>
    
            @if(Auth::user())
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            <a class="logOut-btn" href="{{ route('logout') }}" 
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                LOGOUT
            </a>
        @else
            <a href="{{ url('/login') }}">LOGIN</a>
        @endif

        <a class="shop-btn">SHOP</a>
</div>

    </div>
    @session('success')
        <div class="alert alert-success" role="alert"> 
            {{ $value }}
        </div>
    @endsession
    <div class="click-divs" data-target="test1">
        <section class="dashboard-top-sec">
           <div class="container-fluid">
               <div class="dashbaord-imgText">
                    <div class="cir-img school-dash-cir-img">
                        <a><img src="{{ $school->school_logo ?? "" }}" alt=""></a>
                    </div>
                    <h1>Welcome to your dashboard <br> {{ $event->event_name }}</h1>
                </div>
                <div class="parent-dash">
                     <div class="card">
                        <div class="top-list">
    <div class="td-box">
        <div class="top-data-part">
            <label>Event Name</label>
            <input type="text" value="{{ $event->event_name }}" readonly>
        </div>
    </div>

    <div class="td-box">
        <div class="top-data-part">
            <label>Colour Blast Event Date</label>
            <input type="text" value="{{ \Carbon\Carbon::parse($school->event_date)->format('d/m/Y') }}" readonly>
        </div>
    </div>

    <div class="td-box">
        <div class="top-data-part">
            <label>Registration Close Date</label>
            <input type="text" value="{{ \Carbon\Carbon::parse($school->registration_end_date)->format('d/m/Y') }}" readonly>
        </div>
    </div>

    <div class="td-box">
        <div class="top-data-part">
            <label>Organisation Register Close Date</label>
            <input type="text" value="{{ \Carbon\Carbon::parse($school->registration_rego_end_date)->format('d/m/Y') }}" readonly>
        </div>
    </div>

    <div class="td-box">
        <div class="top-data-part">
            <label>Merchandise Order Close Date</label>
            <input type="text" value="{{ \Carbon\Carbon::parse($school->merch_order_end_date)->format('d/m/Y') }}" readonly>
        </div>
    </div>

    <div class="td-box">
        <div class="top-data-part">
            <label>Merch Order End Date</label>
            <input type="text" value="N/A" readonly>
        </div>
    </div>
</div>

                        <div class="top-btnList">
                            <div class="top-data-btn">
                                <a href="{{ url('/organisation/?id='.base64_encode($school->id))}}"><button>Fundraising Page</button></a>
                            </div>
                            <div class="top-data-btn">
                                <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button>Sponsor Page</button></a>
                            </div>
                            <div class="top-data-btn">
                                <a href="{{ url('/create-website-page?school-id='.base64_encode($school->id))}}"><button>Edit Website</button></a>
                            </div>
                            <div class="top-data-btn">
                                <a href="{{ url('/update-details')}}"><button>Update Password & Email</button></a>
                            </div>
                            <div class="top-data-btn">
                                <a href="{{ url('register-a-fundraiser?school-id='. base64_encode($school->id) ) }}"><button>Register A Fundraise</button></a>
                            </div>
                            <div class="top-data-btn">
                                <a href="mailto:?subject=Registration Page link for our event&body=This is the Registration Page link for our event url : {{ url('/student-parent-registrations/?school-id='. base64_encode($school->id)) }}"><button>Email Registration Page Link</button></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="grid-line1">
            <!--    <div class="d-none">-->
            <!--        <div class="sch-nav">-->
        <!--    <div class="data-box">-->
        <!--        <h2>Fund Raised</h2>-->
        <!--    </div>-->
        <!--    <div class="data-icon">-->
        <!--        <i class="fa-solid fa-chart-column"></i>-->
        <!--        <h2>${{ number_format($donations_cal) ?? 0 }}</h2>-->
        <!--    </div>-->
        <!--</div>-->
            <!--        <div class="sch-nav">-->
        <!--    <div class="data-box">-->
        <!--        <h2>ACTIVE FUNDRAISERS</h2>-->
        <!--    </div>-->
        <!--    <div class="data-icon">-->
        <!--        <i class="fa fa-user-plus" aria-hidden="true"></i>-->
        <!--        <h2>{{ $childs_data->count() ?? 0}}</h2>-->
        <!--    </div>-->
        <!--</div>-->
            <!--        <div class="sch-nav">-->
        <!--    <div class="data-box">-->
        <!--        <h2>TOTAL PARTICIPANT PROFILES</h2>-->
        <!--    </div>-->
        <!--    <div class="data-icon">-->
        <!--        <i class="fa-solid fa-user-group"></i>-->
        <!--        <h2>{{ $childs->count() ?? 0 }}</h2>-->
        <!--    </div>-->
        <!--</div>-->
            <!--    </div>-->
        </div>
        <div class="grid-line2 d-none">
            <div class="card">
            <div class="card-heading">
                <span class="icon">📝</span>
                <h2>Registration Overview</h2>
            </div>
            <div class="cs-dFlex">
                <div class="donut-canva">
                    <canvas id="campaignDonut"></canvas>
                </div>
                <div class="days-name">
                    <span>January</span>
                    <span>February</span>
                    <span>March</span>
                    <span>April</span>
                    <span>May</span>
                    <span>June</span>
                    <span>July</span>
                    <span>August</span>
                    <span>September</span>
                    <span>October</span>
                    <span>November</span>
                    <span>December</span>
                </div>
            </div>
        </div>
            <div class="card">
            <div class="card-heading">
                <span class="icon">🎯</span>
                <h2>Fundraising Goal</h2>
            </div>
            <div class="cl-dFlex">
                <div class="cl-text">
                    <h4>{{ $event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised }}%</h4>
                    <p>{{ $event->fundraising_goal_reason ?? "" }}</p>
                </div>
                <div class="leaderboard">
                    <div class="bar-box">
                        <div class="bar-flex">
                            <span>
                                Funds Raised ${{ $school_donation->funds_raised ?? "" }}
                            </span>
                            <span>
                                Goal ${{ $event->fundraising_goal ?? "" }}
                            </span>
                        </div>
                        <div class="bar">

                            <div class="progress">
                                <div class="progress-bar" style="width: {{ $event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised }}%; background-color:#F32085" role="progressbar" aria-valuenow="{{ $school_donation->funds_raised ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $event->fundraising_goal ?? '' }}"></div>
                            </div>
                            
                            <div class="progress">
    <div class="progress-bar"
        style="width: {{ $event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised }}%; background-color:#F32085; text-align:center; color:white; font-weight:bold; font-size: 18px;"
        role="progressbar"
        aria-valuenow="{{ $school_donation->funds_raised ?? '' }}"
        aria-valuemin="0"
        aria-valuemax="{{ $event->fundraising_goal ?? '' }}">
        
        {{ round($event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised) }}%
    </div>
</div>


                        </div>
                    </div>
                </div> 
            </div>
            <div class="eastGreen-btns">
                <a href="{{ url('/organisation/?id='. base64_encode($school->id))}}" target="_blank">Fundraising Page</a>
                
            </div>
        </div>
        </div>
        <div class="grid-line2">
            <div class="card">
                <div class="newbar-fundrais-box">
                    <div class="timerBoss">
                        <div class="main_row" style="justify-content:center">
                            @if($school->fundraising_end_date <= \Carbon\Carbon::today()->toDateString())
                                <div class="text-center">
                                    <h1 class="suh-fundraising_panel_heading">FUNDRAISING CLOSED</h1>
                                </div>
                                <div class="text-center">
                                    <h1 class="suh-fundraising_panel_heading mt-5">{{ \Carbon\Carbon::parse($school->fundraising_end_date)->format('F j, Y') }}</h1>
                                </div>
                                @else    
                                <div class="text-center">
                                    <h2 class="suh-fundraising_panel_heading">FUNDRAISING CLOSES</h2>
                                </div>    
                                <div class="fundraising_closes_times suh-fundraising_closes_times">
                                    <div class="timer_mz">
                                        <div class="timer">
                                            <div class="circle">
                                                <div class="count"><span id="days"></span> <br> <span>Days</span></div>
                                            </div>
                                            <div class="circle">
                                                <div class="count"><span id="hours"></span> <br> <span>Hrs</span></div>
                                            </div>
                                       
                                            <div class="circle">
                                                <div class="count"><span id="minutes"></span> <br> <span>Min</span></div>
                                            </div>
                                            <div class="circle">
                                                <div class="count"><span id="seconds"></span> <br> <span>Sec</span></div>
                                            </div>
                                        </div>
                                    </div>    
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="fund-bar fund-school-bar">
                            <div class="cir-img with-barImg">
                                <img src="{{ $school->school_logo ?? "" }}" alt="">
                            </div>
                            <div class="bar-box">
                                <div class="bar-flex">
                                    <span>
                                        Funds Raised ${{ $school_donation->funds_raised ?? "" }}
                                    </span>
                                    <span>
                                        Goal ${{ $event->fundraising_goal ?? "" }}
                                    </span>
                                </div>
                                <div class="bar"> 
                                    <div class="progress">
                                        @php
                                            $goal = $event != null ? $event->fundraising_goal : 1;
                                            $raised = $school_donation ? $school_donation->funds_raised : 0;
                                            $percentage = $goal > 0 ? round(($raised * 100) / $goal) : 0;
                                            $rem = $goal - $raised;
                                        @endphp
                                        <div class="progress-bar"
                                            style="width: {{ $percentage }}%; background-color:#F32085; position: relative; text-align: center; color: white; font-weight: bold;"
                                            role="progressbar"
                                            aria-valuenow="{{ $raised ?? '' }}"
                                            aria-valuemin="0"
                                            aria-valuemax="{{ $goal ?? '' }}">
                                            {{ $percentage }}%
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bar-star">
                                <img src="{{ asset('frontend/assets/images/star-img.png')}}" alt="">
                            </div>
                        </div>
                    <div class="bar-p">
                        <p>You’re only ${{ $rem }} away from hitting your goal!</p>
                        <p>Keep the momentum going by encouraging your registered fundraising participants to share their profiles and gain donations.
                           You’ve got this - happy fundraising! 
                        </p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="total-inform">
                    <div class="top-h-and-icon">
                        <!--<i class="fa fa-desktop" aria-hidden="true"></i>-->
                        REGISTRATIONS & donations
                    </div>
                    <div class="showing-real-data">
                        <div class="the-four">
                            <div class="tf-box">
                                <div class="data">{{ $childs->count() ?? 0 }}</div>
                                <h4>Total Participants </h4>
                            </div>
                            <div class="tf-box">
                                <div class="data">N/A</div>
                                <h4>Sponsored Entrants</h4>
                            </div>
                            <div class="tf-box">
                                <div class="data">N/A</div>
                                <h4>Offline Registrations</h4>
                            </div>
                        </div>
                        <div class="the-four">
                            <div class="tf-box">
                                <div class="data">N/A</div>
                                <h4>Hidden Profiles</h4>
                            </div>
                            <div class="tf-box">
                                <div class="data">{{ $childs_data->count() ?? 0}}</div>
                                <h4>Active Fundraisers</h4>
                            </div>
                            <div class="tf-box">
                                <div class="data">${{ number_format($donations_cal) ?? 0 }}</div>
                                <h4>Fund Raised</h4>
                            </div>
                        </div>
                        <div class="the-four">
                            <div class="tf-box">
                                <div class="data">N/A</div>
                                <h4>Inactive Fundraisers</h4>
                            </div>
                            <div class="tf-box">
                                <div class="data">N/A</div>
                                <h4>Offline Donations</h4>
                            </div>
                            <div class="tf-box">
                                <div class="data">N/A</div>
                                <h4>Total Donations </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid cf-cont">
            <div class="grid-line3">
                <div class="fundraising-section c1">
                    <div class="fundraising-header">
                        <h2> <span class="icon">📅</span>EVENT DETAILS</h2>
                        <div class="fundraising-total">${{ number_format($donations_cal,2) ?? 0 }}</div>
                    </div>
                    <div id="fundraisingBar" class="fundraising-bars"></div>
                    <div class="eastGreen-btns eastGreen-btns2">
                       <a href="{{ url('/campaign_summary/?id='. base64_encode($school->id))}}">Campaign Summary</a>
                    </div>
                </div>
                <div class="card c2">
                    <div class="card-heading">
                        <span class="icon">📈</span>
                        <h2>Weekly</h2>
                    </div>
                    <canvas id="weeklyChart"></canvas>
                </div>
                <div class="card c3">
                <div class="card-heading">
                    <span class="icon">🥇</span>
                    <h2>Individual Leaderboard</h2>
                </div>
                <div class="leaderboard" id="individual-leaderboard">
                    @php $colours = ['#f32085','#6d5789', '#56923c', '#f1e70d', '#03aad6']; @endphp
                    @for($i =0; $i < 5; $i++)
                        @php $colour = $i == 0 ? 'color:#fff' : ''; @endphp
                        @if(isset($class_donations[$i]))
                            <div class="leaderboard-item" style="background:{{ $colours[$i] }}; {{ $colour }};">{{ $class_donations[$i]->first_name }} {{ substr( $class_donations[$i]->last_name, 0, 1) }} <span>${{ $class_donations[$i]->total_amount }}</span></div>
                        @else
                            <div class="leaderboard-item" style="background:{{ $colours[$i] }}; {{ $colour }};">Awaiting Donation <span>$-</span></div>  
                        @endif 
                    @endfor
                </div>
            </div>
                <!--<div class="card" style="padding: 0 0px;">-->
        <!--    <section class="EventControl-sec">-->
        <!--        <div class="container">-->
        <!--            <div class="row">-->
        <!--                <div class="col-lg-12">-->

        <!--        <div class="event-details">-->

        <!--            <div class="ed-h">-->

        <!--                <h1>-->

        <!--                    EVENT DETAILS-->

        <!--                </h1>-->

        <!--            </div>-->

        <!--            <div class="ed-inputs">-->

        <!--                <div class="ed-flex">-->

        <!--                    <button>EVENT NAME:</button>-->

        <!--                    <input type="text" name="" id="" value="{{ $event->event_name }}" readonly>-->

        <!--                </div>-->

        <!--                <div class="ed-flex">-->

        <!--                    <button>Colour Blast Event Date:</button>-->

        <!--                    <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->event_date)->format('d/m/Y') }}" readonly>-->

        <!--                </div>-->

        <!--                <div class="ed-flex">-->

        <!--                    <button>registration Close Date:</button>-->

        <!--                    <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->registration_end_date)->format('d/m/Y') }}" readonly>-->

        <!--                </div>-->

        <!--                <div class="ed-flex">-->

        <!--                    <button>Organisation Register Close Date:</button>-->

        <!--                    <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->registration_rego_end_date)->format('d/m/Y') }}" readonly>-->

        <!--                </div>-->

        <!--                <div class="ed-flex">-->

        <!--                    <button>Merchandise Order Close Date:</button>-->

        <!--                    <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->merch_order_end_date)->format('d/m/Y') }}" readonly>-->

        <!--                </div>-->

        <!--            </div>-->

        <!--        </div>-->

        <!--    </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </section>-->
        <!--</div>-->
                <!--<div class="card" style="padding: 0 0px;">-->
        <!--       <section class="EventControl-sec">-->
        <!--        <div class="container">-->
        <!--            <div class="row">-->
        <!--               <div class="col-lg-12">-->

        <!--        <div class="control-panels">-->

        <!--            <div class="cp-h">-->

        <!--                <h1>-->

        <!--                    CONTROL PANEL-->

        <!--                </h1>-->

        <!--            </div>-->

        <!--            <div class="cp-inputs">-->

        <!--                <div class="cp-flex">-->

        <!--                    <a href="{{ url('/organisation/?id='.base64_encode($school->id))}}">Fundraising Page</a>-->

        <!--                    <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}">Sponsors Page</a>-->

        <!--                </div>-->

        <!--                <div class="cp-flex">-->

        <!--                    <a href="{{ url('/create-website-page?school-id='.base64_encode($school->id))}}">Edit Website</a>-->

        <!--                    <a href="">Update Password & Email</a>-->

        <!--                </div>-->

        <!--                <div class="cp-flex">-->

        <!--                    <a href="mailto:?subject=Registration Page link for our event&body=This is the Registration Page link for our event url : {{ url('/student-parent-registrations/?school-id='. base64_encode($school->id)) }}">Email Registration Page Lnik</a>-->

        <!--                    <a style="color:white" id="copyRegistrationlink" data-url="{{ url('student-parent-registrations?school-id='. base64_encode($school->id) ) }}">Registration Link</a>-->

        <!--                </div>-->

        <!--                <div class="cp-flex">-->

        <!--                    <a href="{{ url('register-a-fundraiser?school-id='. base64_encode($school->id) ) }}">Register a Fundraiser</a> -->
        <!--                    <a href="{{ url('sponsor-a-fundraiser?school-id='. base64_encode($school->id) ) }}">Sponsor a Fundraiser</a>-->

        <!--                </div>-->

        <!--            </div>-->

        <!--        </div>-->

        <!--    </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </section>-->
        <!--</div>-->
            </div>
        </div>
        <section class="campEvent-sec">
            <div class="container-fluid">
                <div class="campEvent-h">
                    <h1>Event Details
                    </h1>
                </div>
                <div class="cE-new-fields">
                    <div class="cE-box">
                        <div class="cE-div">
                            <label>Event Name</label>
                            <span>Wilsonton State School Colour Blast Fun Run</span>
                        </div>
                        <div class="cE-div">
                            <label>URL Name</label>
                            <span>www.colourblast.com.au/wilsontonstateschool</span>
                        </div>
                        <div class="cE-div">
                            <label>Event Type</label>
                            <span>Hosted Fun Run</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Fundraising</label>
                            <span>Yes</span>
                        </div>
                        <div class="cE-div">
                            <label>Fundraising Goal</label>
                            <span>$5,000</span>
                        </div>
                        <div class="cE-div">
                            <label>Fundraising & Incentive Program Choice</label>
                            <span>Rewards (Gift Card Incentive)</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Fundraising Split</label>
                            <span>70/25/5</span>
                        </div>
                        <div class="cE-div">
                            <label>Event Date</label>
                            <span>08/12/2025</span>
                        </div>
                        <div class="cE-div">
                            <label>Colour Blast Cost (Set by Colour Blast)</label>
                            <span>$0</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Participant Entry Fee (Set by Organisation)</label>
                            <span>$0</span>
                        </div>
                        <div class="cE-div">
                            <label>Total Participant Fee</label>
                            <span>$0</span>
                        </div>
                        <div class="cE-div">
                            <label>Registration Fundraising Amt (per participant)</label>
                            <span>Registration Fundraising Amt (per participant)</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Colour Blast Invoice</label>
                            <span>$0.00</span>
                        </div>
                        <div class="cE-div">
                            <label>Charge Method</label>
                            <span>Participant /Parent</span>
                        </div>
                        <div class="cE-div">
                            <label>Registration Start Date</label>
                            <span>14/09/2025</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Registration Close Date</label>
                            <span>21/11/2025</span>
                        </div>
                        <div class="cE-div">
                            <label>Organisation Registration End Date</label>
                            <span>21/11/2025</span>
                        </div>
                        <div class="cE-div">
                            <label>Fundraising Start Date</label>
                            <span>14/09/2025</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Fundraising End Date</label>
                            <span>21/11/2025</span>
                        </div>
                        <div class="cE-div">
                            <label>Product order Shipping Date</label>
                            <span>Refer to organisation form</span>
                        </div>
                        <div class="cE-div">
                            <label>Incentives Issued Date</label>
                            <span>05/12/2025</span>
                        </div>
                      
                        <div class="cE-div">
                            <label>Fundraising Settlement Due Date</label>
                            <span>05/12/2025</span>
                        </div>
                        <div class="cE-div">
                            <label>Merchandise Choice</label>
                            <span>No</span>
                        </div>
                        <div class="cE-div">
                            <label>Merchandise Change/Order Close Date</label>
                            <span>-</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Total Number Participants</label>
                            <span>0</span>
                        </div>
                        <div class="cE-div">
                            <label>Total Donations</label>
                            <span>0</span>
                        </div>
                        <div class="cE-div">
                            <label>Average Donation Amount</label>
                            <span>0</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Registered for GST</label>
                            <span>Yes</span>
                        </div>
                        <div class="cE-div">
                            <label>ABN Number</label>
                            <span>-</span>
                        </div>
                        <div class="cE-div">
                            <label>Account Name</label>
                            <span>-</span>
                        </div>
                    
                        <div class="cE-div">
                            <label>Bank Name</label>
                            <span>-</span>
                        </div>
                        <div class="cE-div">
                            <label>BSB</label>
                            <span>-</span>
                        </div>
                        <div class="cE-div">
                            <label>Account Number</label>
                            <span>-</span>
                        </div>
                    </div>
            </div>
        </section>
    </div>
    <div class="click-divs" data-target="test2">
        <div class="card merch-card">
                <section class="merchandise-sec">
                    <div class="container">

        <div class="row">

            <div class="col-lg-12 pr-pink-b">

                <div class="row">

                    <div class="col-lg-4">

                        <div class="pr-text">

                            <div class="pr-heading">

                                <h1>Merchandise</h1>

                            </div>

                            <div class="pr-p">

                                <p>Lorem ipsum dolor sit amet consectetur. Tristique orci id ultrices varius non.</p>

                            </div>

                            <div class="pr-btn">

                                <button>SHOP NOW</button>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-8">

                        <!-- Slider main container -->

                        <div class="swiper">

                            <!-- Additional required wrapper -->

                            <div class="swiper-wrapper">

                                <!-- Slides -->

                                <div class="swiper-slide">

                                    <div class="pr-div">

                                        <div class="product-center_img">

                                            <img src="{{ asset('frontend/assets/images/merchan-slide1.png') }}" alt="">

                                        </div>

                                    </div>
                                    
                                    <div class="pr-select">

                                            <div class="pr-price">

                                                $29.99

                                            </div>

                                            <div class="pr-cart">

                                                <img src="{{ asset('frontend/assets/icons/m-cart.png') }}" alt="">

                                            </div>

                                    </div>

                                </div>

                                <div class="swiper-slide">

                                    <div class="pr-div">

                                        <div class="product-center_img">

                                            <img src="{{ asset('frontend/assets/images/merchan-slide2.png') }}" alt="" style="padding-top:25px">

                                        </div>

                                    </div>
                                    
                                    <div class="pr-select">

                                            <div class="pr-price">

                                                $29.99

                                            </div>

                                            <div class="pr-cart">

                                                <img src="{{ asset('frontend/assets/icons/m-cart.png') }}" alt="">

                                            </div>

                                    </div>

                                </div>

                                <div class="swiper-slide">

                                    <div class="pr-div">

                                        <div class="product-center_img">

                                            <img src="{{ asset('frontend/assets/images/merchan-slide3.png') }}" alt="" style="padding-top:25px">

                                        </div>

                                    </div>
                                    
                                     <div class="pr-select">

                                            <div class="pr-price">

                                                $29.99

                                            </div>

                                            <div class="pr-cart">

                                                <img src="{{ asset('frontend/assets/icons/m-cart.png') }}" alt="">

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
                </section>
            </div>
        
    </div>
    <div class="click-divs" data-target="test3">
        <!--reports table-->
    <h2 class="reports-tb-h">Reports</h2>
          <div class="card">
    <div class="row mb-3 suh-report-row">
        <div class="col-md-4">
            <div class="suh-reports-col">
                <label for="filter_report">Report</label>
                <select id="filter_report" class="form-control">
                <option value="">Select</option> 
                <option value="PROFILE">Profile Report</option> 
                <option value="FULLREPORT">Registration Report</option> 
                <option value="FUNDRAISING">Donation Report</option>
                <option value="PACKING">Packing Report</option>
                <option value="CLASS">Class Group Fundraising Ranking Report</option>
                <option value="STUDENT">Fundraiser Ranking Report</option>
                <option value="SPONSOREDREPORT">Sponsored Participant Report</option>
                <option value="ACTIVEFUNDREPORT">Active Fundraiser Report</option>
            </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="suh-reports-col"> 
                <label for="filterClass">Class Name</label>
                <select id="filterClass" class="form-control">
                <option value="">Select</option> 
                @foreach($child_classes as $class)
                    <option value="{{ $class->class_id }}">{{ $class->class_name }}</option>  
                @endforeach  
            </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="suh-reports-col"> 
                <label for="individual">Individual</label>
                <select id="individual" class="form-control">
                <option value="">Select</option> 
                
            </select>
            </div>
        </div>
    </div>
    <table id="myTable2" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Participant Profile Name</th>
                <th>Participant First Name</th>
                <th>Participant Last Name</th>
                <th>Participant Nickname</th>
                <th>Participant Tshirt</th>
                <th>Participant Hat</th>
                <th>Participant Class 1 Group</th>
                <th>Participant Class 2 Group</th>
                <th>Participant Class 3 Group</th>
                <th>Participant Class 4 Group</th>
                <th>Amount Raised</th>
                <th>Parent First Name</th>
                <th>Parent Last Name</th>
                <th>Parent Email</th>
                <th>Parent Mobile Number</th> 
            </tr>
        </thead>
        <thead></thead>
        <tbody> </tbody>
    </table>
</div>
     
    </div>
    <div class="click-divs" data-target="test4">
        <div class="manage-pr-top">    
            <h2 class="tb-h">Manage Profiles</h2>
            <p class="tb-p">
                VIEW FUNDRAISING PAGES, EDIT PROFILE DETAILS, HIDE PROFILES, CHANGE FUNDRAISING GOAL, 
                CHANGE CLASS/GROUP & LOG OFFLINE (CASH) DONATIONS
            </p>
        </div>
        <div class="card">
            <div class="manage-profile-table">
                <table id="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Nickname</th>
                            <th>Class 1</th>
                            <th>Class 2</th>
                            <th>Class 3</th>
                            <th>Class 4</th>
                            <th>Goal</th>
                            <th>Page</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody> </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="click-divs" data-target="test5">
        <div id="all-sections">
            <section class="new-parti-sec">
                <div class="card">
            <div class="participants-h">
                <h1>PARTICIPANTS registered TO <br> ORGANISATION</h1>
            </div>
            
            <div class="container-fluid">
                <div class="parti-new-box">
                    <div class="parti-box">
                            <div class="parti-slider-img">
                                <img src="{{ $first_child->avatar ?? '' }}" alt="Selected">
                                <div class="big-image-down"  id="child_name">{{ $first_child->first_name ?? "" }} {{ $first_child->last_name ?? "" }}</div>
                            </div>
                            <div class="parti-btns">
                                 <div>
                                    <button class="pageid-open-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">EDIT</button>
                                    <button {{ $disable ?? "" }}>CHANGE SIZE</button>
                                </div>
                                <div>
                                    <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button>DONATIONS</button></a>
                      
                                     @if(!empty($first_child->child_profile_url))
                            <a id="profile_url" href="{{ url('/profile/?'.$school->campaign_name.'/'.$first_child->child_profile_url)}}"><button>PROFILE PAGE</button></a>
                        @else
                              
                        @endif 
                      
                        
                                    
                                </div>
                                <div>
                                    <button class="fifth-btn">COPY LINK TO PROFILE PAGE</button>
                                </div>
                            </div>
                            <div class="gp-green">
                                <div class="gp-text">
                                    <h1>INCENTIVE STARS</h1>
                                </div>
                                <div class="gp-star">
                                    <span>
                                        <img src="{{ asset('frontend/assets/images/yellow-star.png') }}" alt="">
                                    </span>
                                    <span>
                                        <img src="{{ asset('frontend/assets/images/yellow-star.png') }}" alt="">
                                    </span>
                                </div>
                                <div class="gp-card-text">
                                    <h1>GIFT CARD CREDIT <br>
                                        EARNED <span> $ </span> 0.00
                                    </h1>
                                </div>
                            </div>
                         </div>
                    <div class="parti-box">
                        <form>
                        <div class="owl-form">
                            <label class="form-label">Profile Name</label>
                            <input type="text" class="owl-form-control" id="name" value="{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}">
                        </div>
                        <div class="owl-form-row">
                            <div class="owl-form-group">
                                <label class="form-label">First Name</label>
                                <input type="text" class="owl-form-control" id="fname" value="{{ $first_child->first_name ?? '' }}">
                            </div>
                            <div class="owl-form-group">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="owl-form-control" id="lname" value="{{ $first_child->last_name ?? '' }}">
                            </div>
                        </div>
                        <div class="owl-form-row">
                            <div class="owl-form-group">
                                <label class="form-label">Class/Group</label>
                                <input type="text" class="owl-form-control" id="class_1" value="{{ $first_child->class_1_name ?? '' }}">
                            </div>
                            <div class="owl-form-group">
                                <label class="form-label">Nickname</label>
                                <input type="text" class="owl-form-control" id="nickname" value="{{ $first_child->nickname ?? '' }}">
                            </div>
                        </div>
                        <div class="owl-form-row">
                            <div class="owl-form-group">
                                <label class="form-label">Class/Group</label>
                                <input type="text" class="owl-form-control" id="class_2" value="{{ $first_child->class_2_name ?? '' }}">
                            </div>
                            <div class="owl-form-group">
                                <label class="form-label">FUNDRAISING GOAL</label>
                                <input type="text" class="owl-form-control" id="fundraising_goal" value="${{ $first_child->fundraising_goal ?? '' }}">
                            </div>
                        </div>
                    </form>
                        <form method="POST" action="{{ route('updateChild') }}">
                            @csrf
                            @if($school->merch_order_end_date <= \Carbon\Carbon::today()->toDateString() || ($first_child != null && $first_child->tshirt_size == null && $first_child != null && $first_child->hat_size == null)) 
                                @php   
                                    $disable = "disabled=disabled"; 
                                @endphp
                            @endif
                            <div class="row">
                        <div class="col-lg-6"> 
                            <label class="owl-form-label">T-Shirt</label> 
                            <select class="c-dropdown dropdown-select" name="tshirt_size" id="tshirt_size" {{ $disable ?? "" }}>
                                <option value="">Choose</option>
                                <option value="Size 5" {{ $first_child != null && $first_child->tshirt_size == 'Size 5' ? 'selected=selected' : "" }}>Size 5</option>
                                <option value="Size 7" {{ $first_child != null  && $first_child->tshirt_size == 'Size 7' ? 'selected=selected' : "" }}>Size 7</option>
                                <option value="Size 9" {{ $first_child != null  && $first_child->tshirt_size == 'Size 9' ? 'selected=selected' : "" }}>Size 9</option>
                                <option value="Size 12" {{ $first_child != null  && $first_child->tshirt_size == 'Size 12' ? 'selected=selected' : "" }}>Size 12</option>
                                <option value="Size Xs" {{ $first_child != null  && $first_child->tshirt_size == 'Size Xs' ? 'selected=selected' : "" }}>Size Xs</option>
                                <option value="Size S" {{ $first_child != null  && $first_child->tshirt_size == 'Size S' ? 'selected=selected' : "" }}>Size S</option>
                                <option value="Size M" {{ $first_child != null  && $first_child->tshirt_size == 'Size M' ? 'selected=selected' : "" }}>Size M</option>
                            </select> 
                        </div>
                        <div class="col-lg-6 owl-col"> 
                            <label class="owl-form-label">Bucket Hat</label>
                            <input type="text" value="Yes">
                            <!--<select class="c-dropdown dropdown-select" name="hat_size" id="hat_size" {{ $disable ?? "" }}> -->
                            <!--    <option value="">Choose</option> -->
                            <!--    <option value="2" {{ $first_child != null && $first_child->hat_size == '2' ? 'selected=selected' : "" }}>2</option> -->
                            <!--    <option value="3" {{ $first_child != null  && $first_child->hat_size == '3' ? 'selected=selected' : "" }}>3</option> -->
                            <!--    <option value="4" {{ $first_child != null  && $first_child->hat_size == '4' ? 'selected=selected' : "" }}>4</option> -->
                            <!--</select> -->
                        </div>
                    </div>
                        </form> 
                        <div class="cl-dFlex">
                            <div class="leaderboard">
                                <div class="bar-box">
                                    <div class="bar-flex barPink-flex">
                                        <span>
                                            Funds Raised ${{ $school_donation->funds_raised ?? "" }}
                                        </span>
                                        <span>
                                            Goal ${{ $event->fundraising_goal ?? "" }}
                                        </span>
                                    </div>
                                    <div class="bar bar-two">
                                        <div class="progress">
                                            <div class="progress-bar"
                                                style="width: {{ $event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised }}%; background-color:#F32085; text-align:center; color:white; font-weight:bold; font-size: 18px;"
                                                role="progressbar"
                                                aria-valuenow="{{ $school_donation->funds_raised ?? '' }}"
                                                aria-valuemin="0"
                                                aria-valuemax="{{ $event->fundraising_goal ?? '' }}">
        
                                                {{ round($event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised) }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="parti-box">
                        <div class="gp-pink"> 
                            <div class="gp-pink-text"> 
                                <h1>RECENT DONATIONS TO <br> 
                                    Sponsors Page 
                                </h1> 
                            </div> 
                            <div class="gp-inputs"> 
                                @for($i =0; $i < 5; $i++)
                                    @if(isset($first_child_donations[$i]))
                                        <div class="gp-flex">
                                            <input type="text" value="${{ $first_child_donations[$i]['selected_amount'] }}" readonly> 
                                            @if($first_child_donations[$i]['is_anonymous'] == 1)
                                                <input type="text" value="Anonymous" readonly>
                                            @else
                                                <input type="text" value="{{ $first_child_donations[$i]['first_name'] }} {{ $first_child_donations[$i]['last_name'] }}" readonly>
                                            @endif 
                                        </div>
                                    @else
                                        <div class="gp-flex">
                                            <input type="text" value="$-" readonly>
                                            <input type="text" value="Awaiting Donation" readonly>
                                        </div>
                                    @endif 
                                @endfor
                            </div> 
                            <div class="gp-btn"> 
                                <button>Donation List</button> 
                            </div>
                        </div>
                        @if(isset($child))
                    <div class="badges-back">
            <div class="badg-h">
                <h1>BADGES EARNT</h1>
            </div>
            @php $goal_percent = $child->fundraising_goal > 0 ? (($child->funds_raised * 100) / $child->fundraising_goal) : $child->funds_raised @endphp
            <div class="row">
                <div class="col-lg-2">
                    <div class="badg-box">
                        <div class="badg-img">
                            <img style="opacity: {{ $goal_percent >= 25 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg1.png')}}" alt="">
                        </div>
                        <span>25% Of Goal</span>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="badg-box">
                        <div class="badg-img">
                            <img style="opacity: {{ $goal_percent >= 50 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg3.png')}}" alt="">
                        </div>
                        <span>50% Of Goal</span>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="badg-box">
                        <div class="badg-img">
                            <img style="opacity: {{ $goal_percent >= 75 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg2.png')}}" alt="">
                        </div>
                        <span>75% Of Goal</span>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="badg-box">
                        <div class="badg-img">
                            <img style="opacity: {{ $goal_percent >= 100 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg4.png')}}" alt="">
                        </div>
                        <span>100% Of Goal</span>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="badg-box">
                        <div class="badg-img">
                            <img style="opacity: {{ $child->donation_count == 10 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg5.png')}}" alt="">
                        </div>
                        <span>received 10 <br> Donation</span>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="badg-box">
                        <div class="badg-img">
                            <img style="opacity: 0.2;" src="{{ asset('frontend/assets/images/bdg6.png')}}" alt="">
                        </div>
                        <span>highest <br> Fundraiser</span>
                    </div>
                </div>
            </div>
        </div>
                    @endif
                </div>
                </div>
            </div>
        </div>
            </section>
        </div>
        <div id="section-pagination" style="text-align:center; margin-top:20px;">
            <button id="prev-section">Prev</button>
            <span id="section-page-info" style="margin:0 10px;"></span>
            <button id="next-section">Next</button>
        </div>    
    
        <section class="card d-none">
            
            @if($first_child != null)
                <div class="container"> 
            <div class="row">

                <!-- LEFT: Big Image --> 
                <div class="col-lg-5 text-center">
                    <div id="big-image">
                        <img src="{{ $first_child->avatar ?? '' }}" alt="Selected">
                    </div>
                    <div class="big-image-down"  id="child_name">{{ $first_child->first_name ?? "" }} {{ $first_child->last_name ?? "" }}</div>
                    <button class="edit-btn pageid-open-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">EDIT</button>
                </div> 
                <!-- RIGHT: Carousel + Form -->  
                <div class="col-lg-7"> 
                    <div class="owl-carousel owl-theme mb-4">
                        @foreach($childs as $child)
                            <div class="item" data-child-id="{{ $child->id ?? "" }}" 
                            data-child-name="{{ $child->first_name ?? '' }} {{ $child->last_name ?? '' }}"  
                            data-child-fname="{{ $child->first_name ?? '' }}" 
                            data-child-lname="{{ $child->last_name ?? '' }}" 
                            data-child-class_1="{{ $child->class_1_name ?? '' }}"
                            data-child-class_2="{{ $child->class_2_name ?? '' }}"
                            data-child-nickname="{{ $child->nickname ?? '' }}"
                            data-child-fundraising_goal="{{ $child->fundraising_goal ?? '' }}"
                            data-child-tshirt_size="{{ $child->tshirt_size ?? '' }}"
                            data-child-hat_size="{{ $child->hat_size ?? '' }}"
                            data-child-funds_raised="{{ $child->funds_raised ?? '' }}"
                            data-child-facebook_count="{{ $child->facebook_count ?? '' }}"
                            data-child-email_count="{{ $child->email_count ?? '' }}"
                            data-child-link_count="{{ $child->link_count ?? '' }}"
                            data-child-donation_count="{{ $child->donation_count ?? '' }}" 
                            data-full="{{ $child->avatar ?? '' }}"  
                            data-child_profile_url="{{ $child->child_profile_url ?? '' }}"  >

                                <img src="{{ $child->avatar ?? '' }}" />
                                {{ $child->first_name ?? "" }} {{ $child->last_name ?? "" }}
                            </div>
                        @endforeach  
                    </div> 
                        
                     

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Child Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="{{ route('updateChild') }}">
                                    <div class="modal-body">
                                        @csrf
                                        <div class="pageid-popup-box">
                                            <label>Page ID</label>
                                            <br><br>
                                            <label>Fundraising Goal</label>
                                            <input type="text" name="fundraising_goal" id="fundraising_goal_input" value="{{ $first_child->fundraising_goal ?? '' }}" class="pageid-popup-input" />
                                            <input type="hidden" name="child_id" id="child_id_input" value="{{ $first_child->id ?? '' }}">
                                            <input type="hidden" name="updatefrom" id="updatefrom" value="school">
                                            
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="pageid-popup-update" type="submit">UPDATE</button>
                                    </div>
                                </form> 
                            </div>
                        </div>
                    </div>

                    <!-- Form -->

                        <form>
                            <div class="owl-form">
                                <label class="form-label">Profile Name</label>
                                <input type="text" class="owl-form-control" id="name" value="{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}">
                            </div>
                            <div class="owl-form-row">
                                <div class="owl-form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="owl-form-control" id="fname" value="{{ $first_child->first_name ?? '' }}">
                                </div>
                                <div class="owl-form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="owl-form-control" id="lname" value="{{ $first_child->last_name ?? '' }}">
                                </div>
                            </div>
                            <div class="owl-form-row">
                                <div class="owl-form-group">
                                    <label class="form-label">Class/Group</label>
                                    <input type="text" class="owl-form-control" id="class_1" value="{{ $first_child->class_1_name ?? '' }}">
                                </div>
                                <div class="owl-form-group">
                                    <label class="form-label">Nickname</label>
                                    <input type="text" class="owl-form-control" id="nickname" value="{{ $first_child->nickname ?? '' }}">
                                </div>
                            </div>
                            <div class="owl-form-row">
                                <div class="owl-form-group">
                                    <label class="form-label">Class/Group</label>
                                    <input type="text" class="owl-form-control" id="class_2" value="{{ $first_child->class_2_name ?? '' }}">
                                </div>
                                <div class="owl-form-group">
                                    <label class="form-label">FUNDRAISING GOAL</label>
                                    <input type="text" class="owl-form-control" id="fundraising_goal" value="${{ $first_child->fundraising_goal ?? '' }}">
                                </div>
                            </div>
                        </form>

                </div>

                <div class="col-lg-12">

                    <h3 class="suh-column_heading">

                        MERCHANDISE ORDER

                    </h3>

                </div>
                
                <div class="pr-imgs">
                    <div class=imgpr1>
                        <img src="{{ url('public/frontend/assets/images/t-shirt.png') }}" class="cb-img" alt="T-Shirt">
                    </div>
                    <div class=imgpr1>
                        <img src="{{ url('public/frontend/assets/images/hat.png') }}" class="cb-img" alt="Hat">
                    </div>
                </div>

                <form method="POST" action="{{ route('updateChild') }}">
                    @csrf
                    @if($school->merch_order_end_date <= \Carbon\Carbon::today()->toDateString() || ($first_child != null && $first_child->tshirt_size == null && $first_child != null && $first_child->hat_size == null)) 
                        @php   
                            $disable = "disabled=disabled"; 
                        @endphp
                    @endif
                    <div class="row">
                        <div class="col-lg-4 text-center"> 
                            <button class="suh-btn-pink" {{ $disable ?? "" }}>CHANGE SIZE</button>
                            <input type="hidden" name="child_id" id="child_id_merch" value="{{ $first_child != null ?  $first_child->id : '' }}">
                            <input type="hidden" name="updatefrom" id="updatefrom" value="school">
                        </div> 
                        <div class="col-lg-4"> 
                            <label class="owl-form-label">T-Shirt</label> 
                            <select class="c-dropdown dropdown-select" name="tshirt_size" id="tshirt_size" {{ $disable ?? "" }}>
                                <option value="">Choose</option>
                                <option value="Size 5" {{ $first_child != null && $first_child->tshirt_size == 'Size 5' ? 'selected=selected' : "" }}>Size 5</option>
                                <option value="Size 7" {{ $first_child != null  && $first_child->tshirt_size == 'Size 7' ? 'selected=selected' : "" }}>Size 7</option>
                                <option value="Size 9" {{ $first_child != null  && $first_child->tshirt_size == 'Size 9' ? 'selected=selected' : "" }}>Size 9</option>
                                <option value="Size 12" {{ $first_child != null  && $first_child->tshirt_size == 'Size 12' ? 'selected=selected' : "" }}>Size 12</option>
                                <option value="Size Xs" {{ $first_child != null  && $first_child->tshirt_size == 'Size Xs' ? 'selected=selected' : "" }}>Size Xs</option>
                                <option value="Size S" {{ $first_child != null  && $first_child->tshirt_size == 'Size S' ? 'selected=selected' : "" }}>Size S</option>
                                <option value="Size M" {{ $first_child != null  && $first_child->tshirt_size == 'Size M' ? 'selected=selected' : "" }}>Size M</option>
                            </select> 
                        </div>
                        <div class="col-lg-4"> 
                            <label class="owl-form-label">Bucket Hat</label>
                            <select class="c-dropdown dropdown-select" name="hat_size" id="hat_size" {{ $disable ?? "" }}> 
                                <option value="">Choose</option> 
                                <option value="2" {{ $first_child != null && $first_child->hat_size == '2' ? 'selected=selected' : "" }}>2</option> 
                                <option value="3" {{ $first_child != null  && $first_child->hat_size == '3' ? 'selected=selected' : "" }}>3</option> 
                                <option value="4" {{ $first_child != null  && $first_child->hat_size == '4' ? 'selected=selected' : "" }}>4</option> 
                            </select> 
                        </div>
                    </div>
                </form> 
            </div>
        </div>
                <section class="SpBlue-sec">

            <div class="container">

                <div class="sponsor-blue">

                    <div class="spsp-text">

                        <h1 id="purple_name">{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}</h1>

                        <p>We are fundraising this year to be able to build a new building for our senior school.

                        </p>

                    </div>

                    <div class="spsp-btn">
                        
                        <a id="profile_url" href="{{ url('/profile/?'.$school->campaign_name.'/'.$first_child->child_profile_url)}}"><button>PROFILE PAGE</button></a>

                    </div>

                    <div class="fund-bar blue-fund-bar">

                        <div class="cir-img" style="background:transparent;">

                            <img id="profile_page_image" src="{{ $first_child->avatar ?? '' }}" alt="">

                        </div>

                        <div class="bar-box">

                            <div class="bar-flex blue-bar-flex">

                                <span>

                                    Funds Raised $<span id="child_raised">{{ $first_child_donations_count ?? 0 }}</span>

                                </span>

                                <span>

                                    Goal $<span id="child_goal">{{ $first_child->fundraising_goal ?? 0 }}</span>

                                </span>

                            </div>

                            <div class="bar"> 
                                <div class="progress">
                                    <div class="progress-bar" style="width: {{ $first_child->fundraising_goal > 0 ? ($first_child_donations_count * 100) / $first_child->fundraising_goal : $first_child_donations_count }}%; background-color:#F32085" role="progressbar" aria-valuenow="{{ $first_child_donations_count ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $first_child->fundraising_goal ?? '' }}"></div>
                                </div> 
                            </div>

                        </div>

                        <div class="bar-star">

                            <img src="{{ asset('frontend/assets/icons/white-star.png') }}" alt="">

                        </div>

                    </div>

                </div>

            </div>

        </section>
            @endif
            <section class="gp-purple-sec">

        <div class="container">

            <div class="row">

                <div class="col-lg-6">

                    <div class="gp-green">

                        <div class="gp-text">

                            <h1>INCENTIVE STARS</h1>

                            <p>

                                Fundraisers are highly appreciated and rewarded for their efforts.

                                The value of the gift card credit increases as the funds raised

                                reach higher milestones.

                            </p>

                        </div>

                        <div class="gp-star">

                            <span>

                                <img src="{{ asset('frontend/assets/images/yellow-star.png') }}" alt="">

                            </span>

                            <span>

                                <img src="{{ asset('frontend/assets/images/yellow-star.png') }}" alt="">

                            </span>

                        </div>

                        <div class="gp-card-text">

                            <h1>GIFT CARD CREDIT <br>

                                EARNED <span> $ </span> 0.00

                            </h1>

                        </div>

                    </div>

                </div>

                <div class="col-lg-6"> 
                    <div class="gp-pink"> 
                        <div class="gp-pink-text"> 
                            <h1>RECENT DONATIONS TO <br> 
                                Sponsors Page 
                            </h1> 
                        </div> 
                        <div class="gp-inputs"> 
                            @for($i =0; $i < 5; $i++)
                                @if(isset($first_child_donations[$i]))
                                    <div class="gp-flex">
                                        <input type="text" value="${{ $first_child_donations[$i]['selected_amount'] }}" readonly> 
                                        @if($first_child_donations[$i]['is_anonymous'] == 1)
                                            <input type="text" value="Anonymous" readonly>
                                        @else
                                            <input type="text" value="{{ $first_child_donations[$i]['first_name'] }} {{ $first_child_donations[$i]['last_name'] }}" readonly>
                                        @endif 
                                    </div>
                                @else
                                    <div class="gp-flex">
                                        <input type="text" value="$-" readonly>
                                        <input type="text" value="Awaiting Donation" readonly>
                                    </div>
                                @endif 
                            @endfor
                        </div> 
                        <div class="gp-btn"> 
                            <button>Donation List</button> 
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </section>
        </section>
    </div>
    <div class="click-divs" data-target="test6">
        <section class="ResourcesTemplates-sec">
           <div class="container">
        <!--<div class="RT-pink">-->

        <!--    <div class="row">-->

        <!--        <div class="RT-h">-->

        <!--            <h1>-->

        <!--                RESOURCES & TEMPLATES-->

        <!--            </h1>-->

        <!--        </div>-->

        <!--        <div class="RT-flex">-->

        <!--            <a href="{{ $school->event_flyer}}" target="_blank">Event Flyer & FAQ’s</a>-->

        <!--            <a href="{{ $school->school_poster_1_a4}}" target="_blank">Poster 1 - A4</a>-->

        <!--        </div>-->

        <!--        <div class="RT-flex">-->

        <!--            <a href="{{ $school->parent_letter_temp}}" target="_blank">Take Home Letter Template</a>-->

        <!--            <a href="{{ $school->school_poster_1_a3}}" target="_blank">Poster 1 - A3</a>-->

        <!--        </div>-->

        <!--        <div class="RT-flex">-->

        <!--            <a href="{{ $school->offline_sponsorship_form}}" target="_blank">Offline Sponsorship Form</a>-->

        <!--            <a href="{{ $school->school_poster_2_a4}}" target="_blank">Poster 2 - A4</a>-->

        <!--        </div>-->

        <!--        <div class="RT-flex">-->

        <!--            <a href="{{ $school->sm_image_1}}" target="_blank">Social Media Image 1</a>-->

        <!--            <a href="{{ $school->school_poster_1_a3}}" target="_blank">Poster 2 - A3</a>-->

        <!--        </div>-->

        <!--        <div class="RT-flex">-->

        <!--            <a href="{{ $school->sm_image_2}}" target="_blank">Social Media Image 2</a>-->

        <!--            <a href="{{ $school->offline_sponsorship_form}}" target="_blank">Fundraising Certificate</a>-->

        <!--        </div>-->

        <!--        <div class="RT-flex">-->

        <!--            <a href="{{ $school->sm_cover_photo}}" target="_blank">Social Media Cover Photo</a>-->

        <!--            <a href="{{ $school->hf_digital_certificate}}" target="_blank">Highest Fundraiser Award</a>-->

        <!--        </div>-->

        <!--    </div>-->

        <!--</div>-->

        <div class="res-pink-new">
            <div class="new-res-h">
                <h1>Resources & Templates</h1>
            </div>
            <div>
            <!--<div class="res-line">-->
            <!--    <div class="res-part">-->
                 
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Fundraising Event Flyers">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
                 
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Non-Fundraising Event Flyers">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="FAQ’s">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--           @if($school->hf_digital_certificate != null)-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Highest Fundraiser">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        @else-->
            <!--          <div class="inp-btn disabled">-->
            <!--            <input type="text" name="" id="" value="Highest Fundraiser">-->
            <!--            <button disabled>Download</button>-->
            <!--        </div>-->
            <!--             @endif-->
            <!--    </div>-->
            <!--    <div class="res-part">-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="A4 Fundraising Posters">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Social Media Tile Images">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Internal Incentive Ideas">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Promotional Images">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--    <div class="res-part">-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="A3 Fundraising Posters">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Email Header Images">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Take Home Letter Template">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Sponsor Sheet">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--    <div class="res-part">-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="A4 Non-Fundraising Posters">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Letter Head">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Full Gift Card List">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Colour Blast Logo">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--    <div class="res-part">-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="A3 Non-Fundraising Posters">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Advertising Blurbs">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Participation Award">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--        <div class="inp-btn">-->
            <!--            <input type="text" name="" id="" value="Others">-->
            <!--            <button>Download</button>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            </div>
            <div class="res-line">

                {{-- First res-part --}}
                <div class="res-part">
                    <div class="inp-btn">
                        <input type="text" value="Fundraising Event Flyers">
                        @if($school->event_flyer != null)
                            <button onclick="window.open('{{ $school->event_flyer }}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Poster 1 - A4">
                        @if($school->school_poster_2_a4 != null)
                            <button onclick="window.open('{{ $school->school_poster_2_a4 }}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Take Home Letter Template">
                        @if($school->faq != null)
                            <button onclick="window.open('{{ $school->parent_letter_temp}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Poster 1 - A3">
                        @if($school->hf_digital_certificate != null)
                            <button onclick="window.open('{{ $school->school_poster_1_a3}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
                </div>
            
                {{-- Second res-part --}}
                <div class="res-part">
                    <div class="inp-btn">
                        <input type="text" value="Offline Sponsorship Form">
                        @if($school->school_poster_1_a4 != null)
                            <button onclick="window.open('{{ $school->offline_sponsorship_form}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Poster 2 - A4">
                        @if($school->sm_image_1 != null)
                            <button onclick="window.open('{{ $school->school_poster_2_a4}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Social Media Image 1">
                        @if($school->internal_incentive_ideas != null)
                            <button onclick="window.open('{{ $school->sm_image_1}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Poster 2 - A3">
                        @if($school->promotional_images != null)
                            <button onclick="window.open('{{ $school->school_poster_1_a3}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
                </div>
            
                {{-- Third res-part --}}
                <div class="res-part">
                    <div class="inp-btn">
                        <input type="text" value="Social Media Image 2">
                        @if($school->school_poster_1_a3 != null)
                            <button onclick="window.open('{{ $school->sm_image_2}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Fundraising Certificate">
                        @if($school->email_header_images != null)
                            <button onclick="window.open('{{ $school->offline_sponsorship_form}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Social Media Cover Photo">
                        @if($school->parent_letter_temp != null)
                            <button onclick="window.open('{{ $school->sm_cover_photo}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Highest Fundraiser Award">
                        @if($school->sponsor_sheet != null)
                            <button onclick="window.open('{{ $school->hf_digital_certificate}}','_blank')">Download</button>
                        @else
                            <button>Download</button>
                        @endif
                    </div>
                </div>
            
                {{-- Fourth res-part --}}
                <div class="res-part">
                    <div class="inp-btn">
                        <input type="text" value="Non-Fundraising Events">
                        @if($school->school_poster_2_a4 != null)
                            <button onclick="window.open('','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Letter Head">
                        @if($school->letter_head != null)
                            <button onclick="window.open('','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Full Gift Card List">
                        @if($school->full_gift_card_list != null)
                            <button onclick="window.open('{{ $school->full_gift_card_list }}','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Colour Blast Logo">
                        @if($school->colour_blast_logo != null)
                            <button onclick="window.open('{{ $school->colour_blast_logo }}','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
                </div>
            
                {{-- Fifth res-part --}}
                <div class="res-part">
                    <div class="inp-btn">
                        <input type="text" value="ADVERTISING BLURBS">
                        @if($school->school_poster_3_a3 != null)
                            <button onclick="window.open('','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="INTERNAL INCENTIVE IDEAS">
                        @if($school->advertising_blurbs != null)
                            <button onclick="window.open('','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Participation Award">
                        @if($school->participation_award != null)
                            <button onclick="window.open('{{ $school->participation_award }}','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
            
                    <div class="inp-btn">
                        <input type="text" value="Others">
                        @if($school->others != null)
                            <button onclick="window.open('{{ $school->others }}','_blank')">Download</button>
                        @else
                            <button disabled>Download</button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="new-res-btn">
                <button>Download All</button>
            </div>
        </div>
    </div>
        </section>
    </div>
    <div class="click-divs" data-target="test7">
        
    <div class="container my-5 sponsor-pageContainer">
        <div class="sp-box">
            <div class="sp-TextLogo">
            <div class="sp-school-logo">
                 <img src="{{ $school->school_logo ?? "" }}" alt="">
            </div>
            <div class="sp-school-h">
                <h1>{{ $event->event_name }}</h1>
            </div>
        </div>
            <div class="sp-school-content">
            <div class="sp-left">
                <div class="sp-left-p">
                    <p>Saint Stephen’s College is based in Coomera, Gold Coast. As a school, we value honesty, growth and learning.
                    </p>
                    <p>The school has many great events through the year and we are fundraising this year to be able to grow these events
                    </p>
                </div>
                <div class="cl-dFlex">
                    <div class="leaderboard">
                        <div class="bar-box">
                            <div class="bar-flex">
                                <span>
                                    Funds Raised ${{ $school_donation->funds_raised ?? "" }}
                                </span>
                                <span>
                                    Goal ${{ $event->fundraising_goal ?? "" }}
                                </span>
                            </div>
                            <div class="bar">
                                <div class="progress">
                                    <div class="progress-bar"
                                        style="width: {{ $event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised }}%; background-color:#F32085; text-align:center; color:white; font-weight:bold; font-size: 18px;"
                                        role="progressbar"
                                        aria-valuenow="{{ $school_donation->funds_raised ?? '' }}"
                                        aria-valuemin="0"
                                        aria-valuemax="{{ $event->fundraising_goal ?? '' }}">

                                        {{ round($event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised) }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sp-left-btns">
                    <div class="sp-threebtns">
                        <a "{{ url('/profile_search/?id='.base64_encode($school->id))}}" target="_blank"><button>SPONSORS PAGE PROFILE</button></a>
                        <a href=""><button>SPONSORS SHEET</button></a>
                        <a href="mailto:info@example.com"><button>SHARE TO</button></a>
                    
                        <a href=""><button>COPY SPONSORS PAGE LINK</button></a>
                        <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button>SPONSORS PAGE DONATIONS</button></a>
                        <a href="mailto:info@example.com"><button>SHARE VIA EMAIL</button></a>
                    </div>
                </div>
            </div>
            <div class="sp-right">
                <div class="gp-pink">
                    <div class="gp-pink-text">
                        <h1>RECENT DONATIONS TO <br>
                            Sponsors Page
                        </h1>
                    </div>
                    <div class="ps-inputs">
                         @for($i =0; $i < 5; $i++)
                             @if(isset($sponsors[$i]))
                                 <div class="Psponsor-flex">
                                     <input type="text" value="${{ $sponsors[$i]['sponsor_fee'] }}" readonly> 
                                     <input type="text" value="{{ $sponsors[$i]['first_name'] }} {{ $sponsors[$i]['last_name'] }}" readonly>
                                 </div>
                             @else
                                 <div class="Psponsor-flex">
                                     <input type="text" value="$-" readonly>
                                     <input type="text" value="Awaiting Donation" readonly>
                                 </div>
                             @endif 
                         @endfor 
                    </div>
                    <div class="gp-btn">
                        <button>Donation List</button>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
<!--        <section class="pinkSponsor-sec">-->
<!--            <div class="container">-->

<!--        <div class="Psponsor-back">-->

<!--            <div class="ps-heading">-->

<!--                <h1>RECENT DONATIONS TO SPONSORS PAGE-->

<!--                </h1>-->

<!--            </div>-->

<!--            <div class="ps-inputs">-->

<!--                @for($i =0; $i < 5; $i++)-->
<!--                    @if(isset($sponsors[$i]))-->
<!--                        <div class="Psponsor-flex">-->
<!--                            <input type="text" value="${{ $sponsors[$i]['sponsor_fee'] }}" readonly> -->
<!--                            <input type="text" value="{{ $sponsors[$i]['first_name'] }} {{ $sponsors[$i]['last_name'] }}" readonly>-->
<!--                        </div>-->
<!--                    @else-->
<!--                        <div class="Psponsor-flex">-->
<!--                            <input type="text" value="$-" readonly>-->
<!--                            <input type="text" value="Awaiting Donation" readonly>-->
<!--                        </div>-->
<!--                    @endif -->
<!--                @endfor -->
<!--            </div>-->

<!--            <div class="pSponsor-btn">-->

<!--                <button>Donation List</button>-->

<!--            </div>-->

<!--        </div>-->

<!--    </div>-->
<!--        </section>-->
<!--         <section class="eastGreen-sec">-->

<!--    <div class="container">-->

<!--        <div class="eastGreen-background" style="height:auto;">-->

<!--            <div class="participants-h"> -->
<!--                <h1 style="margin-top:0px;">{{ $sponsor_page->first_name ?? "Sponsor" }} {{ $sponsor_page->last_name ?? "Page" }}</h1> -->
<!--            </div> -->
<!--            <div class="row"> -->
                <!-- LEFT: Big Image --> 
<!--                <div class="col-lg-5 text-center">-->
<!--                    <div id="big-image" style="width:175px; height:175px;">-->
<!--                        <img src="{{ asset('frontend/assets//images/owl-img.png')}}" alt="Selected">-->
<!--                    </div>-->
<!--                    <div class="big-image-down">{{ $sponsor_page->first_name ?? "Sponsor" }} {{ $sponsor_page->last_name ?? "Page" }}</div> -->
<!--                </div> -->
                <!-- RIGHT: Carousel + Form -->  
<!--                <div class="col-lg-7"> -->
<!--                    <form>-->
<!--                            <div class="owl-form">-->
<!--                                <label class="form-label">Profile Name</label>-->
<!--                                <input type="text" class="owl-form-control" value="{{ $sponsor_page->first_name ?? 'Sponsor' }} {{ $sponsor_page->last_name ?? 'Page' }}" readonly>-->
<!--                            </div>-->
<!--                            <div class="owl-form-row">-->
<!--                                <div class="owl-form-group">-->
<!--                                    <label class="form-label">Class Group</label>-->
<!--                                    <input type="text" class="owl-form-control" value="" readonly>-->
<!--                                </div>-->
<!--                                <div class="owl-form-group">-->
<!--                                    <label class="form-label">Fundraising Goal</label>-->
<!--                                    <input type="text" class="owl-form-control" value="{{ $event->fundraising_goal ?? '0' }}" readonly>-->
<!--                                </div>-->
<!--                            </div> -->
<!--                            </div>-->
<!--                        </form>-->

<!--                </div>-->
                
<!--                <div class="col-lg-12 d-flex justify-content-center mt-5"> -->
<!--                    <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button class="suh-btn-sponsor">SPONSORS PAGE</button></a>-->
<!--                </div>-->
<!--            </div>-->

<!--        </div>-->

<!--    </div>-->

<!--</section>-->
    </div>
</div>

<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Sidebar Burger Menu For Mobile -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navToggle = document.getElementById('nav-toggle');
        const mainContent = document.querySelector('.sch-main');

        mainContent.addEventListener('click', function(e) {
            // sirf mobile view me kaam kare
            if (window.innerWidth <= 992 && navToggle.checked) {
                navToggle.checked = false; // sidebar band kar do
            }
        });
    });
</script>
<!--Click on tabs to open divs and background color appear on active button-->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const buttons = document.querySelectorAll('.side-nav button');
  const contents = document.querySelectorAll('.click-divs');

  buttons.forEach(button => {
    button.addEventListener('click', () => {

      // ✅ Ignore buttons without data-target (like PAGES)
      const target = button.getAttribute('data-target');
      if (!target) return;

      // Remove active state from all buttons
      buttons.forEach(b => b.classList.remove('active'));
      // Add to the clicked one
      button.classList.add('active');

      // Hide all content sections
      contents.forEach(c => c.classList.remove('active'));

      // Match and show by data-target
      const contentToShow = document.querySelector(`.click-divs[data-target="${target}"]`);
      if (contentToShow) {
        contentToShow.classList.add('active');
      }
    });
  });

  // Default: show first section
  if (buttons.length > 0 && contents.length > 0) {
    buttons[0].classList.add('active');
    contents[0].classList.add('active');
  }
});

// ✅ DropDown Of Sidebar
$(document).ready(function(){
  $(".db").click(function(e){
    e.stopPropagation();

    let dropdown = $(this).next(".dc");

    // Close any other open dropdowns
    $(".dc").not(dropdown).slideUp(250);
    $(".caret-icon").not($(this).find(".caret-icon")).removeClass("rotate");

    // Toggle the clicked dropdown
    dropdown.slideToggle(300);
    $(this).find(".caret-icon").toggleClass("rotate");
  });

  // Close dropdown if click outside
  $(document).click(function(){
    $(".dc").slideUp(250);
    $(".caret-icon").removeClass("rotate");
  });
});
</script>
<!-- Graphs bar Chart Donut with Animation -->
<script>
    // Target (real) data
    const donutData = ['{{ $registration_count[0] ?? 0}}', '{{ $registration_count[1] ?? 0}}', '{{ $registration_count[2] ?? 0}}', '{{ $registration_count[3] ?? 0}}', '{{ $registration_count[4] ?? 0}}','{{ $registration_count[5] ?? 0}}','{{ $registration_count[6] ?? 0}}','{{ $registration_count[7] ?? 0}}','{{ $registration_count[8] ?? 0}}','{{ $registration_count[9] ?? 0}}','{{ $registration_count[10] ?? 0}}','{{ $registration_count[11] ?? 0}}'];
    const barData = ['{{ $registration_fundraising ?? 0 }}', '{{ $donations_cal ?? 0 }}', '{{ $event_fundraising ?? 0 }}', '{{ $fundraising_incentives ?? 0 }}', '{{ $administration ?? 0 }}'];
    const weeklyCost = ['{{ $weekly_registrations[0]["count"]}}', '{{ $weekly_registrations[1]["count"]}}', '{{ $weekly_registrations[2]["count"]}}','{{ $weekly_registrations[3]["count"]}}','{{ $weekly_registrations[4]["count"]}}','{{ $weekly_registrations[5]["count"]}}','{{ $weekly_registrations[6]["count"]}}'];
    const weeklyRevenue = ['{{ $weekly_donations[0]["sum"]}}', '{{ $weekly_donations[1]["sum"]}}', '{{ $weekly_donations[2]["sum"]}}','{{ $weekly_donations[3]["sum"]}}','{{ $weekly_donations[4]["sum"]}}','{{ $weekly_donations[5]["sum"]}}','{{ $weekly_donations[6]["sum"]}}'];

    const zeros = n => new Array(n).fill(0);

    // // --- Donut Chart ---
    // const ctxDonut = document.getElementById("campaignDonut").getContext("2d");
    // const donutChart = new Chart(ctxDonut, {
    //     type: "doughnut",
    //     data: {
    //         labels: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"],
    //         datasets: [{
    //             data: zeros(donutData.length),
    //             backgroundColor: ["#000000", "#C9F3B2", "#C8B6FF", "#FFD6D6", "#FFE1CC", "#E5FF8F", "#B6FFB3", "#FFC8F3", "#D6FFFF", "#FFECB6", "#FFB6B6", "#D3D3D3"],
    //             borderWidth: 0
    //         }]
    //     },
    //     options: {
    //         responsive: true,
    //         maintainAspectRatio: false,
    //         cutout: "70%",
    //         plugins: {
    //             legend: {
    //                 display: false
    //             },
    //             tooltip: {
    //                 enabled: true
    //             }
    //         },
    //         animation: {
    //             animateRotate: true,
    //             animateScale: true,
    //             duration: 1400,
    //             easing: 'easeOutQuart'
    //         }
    //     }
    // });
    
    
    
  //   NEW DONUT CHART WITH 6 MONTHS COLORS     
  // --- Get Last 6 Months Donut Chart ---
  function getLastSixMonths() {
    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    const now = new Date();
    let currentMonth = now.getMonth();
    let result = [];
    for (let i = 5; i >= 0; i--) {
      result.push(months[(currentMonth - i + 12) % 12]);
    }
    return result;
  }

  const monthLabels = getLastSixMonths();

  // ✅ Use existing donutData (already declared somewhere above)
  const ctxDonut = document.getElementById("campaignDonut").getContext("2d");
  const donutChart = new Chart(ctxDonut, {
    type: "doughnut",
    data: {
      labels: monthLabels,
      datasets: [{
        data: donutData, // ✅ Use existing variable
        backgroundColor: ["#000000", "#C9F3B2", "#FFE1CC", "#C8B6FF", "#FFD6D6", "#E5FF8F"],
        borderColor: "#ffffff",
        borderWidth: 4,
        hoverOffset: 12
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: "45%",
      layout: {
        padding: {
          top: 20,
          bottom: 20,
          left: 0,
          right: 0
        }
      },
      plugins: {
        legend: {
          display: true,
          position: "right",
          labels: {
            usePointStyle: true,
            pointStyle: "circle",
            boxWidth: 12,
            padding: 16,
            font: {
              size: 15,
              weight: "500",
              family: "'Segoe UI', sans-serif"
            },
            color: "#333"
          }
        },
        tooltip: {
          enabled: true,
          callbacks: {
            label: function(context) {
              const label = context.label || '';
              const value = context.parsed || 0;
              return `${label}: ${value}%`;
            }
          },
          backgroundColor: "#fff",
          titleColor: "#000",
          bodyColor: "#000",
          borderColor: "#ccc",
          borderWidth: 1
        }
      },
      animation: {
        animateRotate: true,
        animateScale: false,
        duration: 1000,
        easing: 'easeOutQuart'
      }
    }
  });


    // --- Fundraising Horizontal Bars (HTML-based) ---
    const fundraisingContainer = document.getElementById("fundraisingBar");
    const labels = [
        "Registration Fundraising",
        "Peer-to-Peer Fundraising",
        "Event Fundraising",
        "Fundraising Incentives",
        "Administration"
    ];
    const colors = ["#f1e70d", "#03aad6", "#56923c", "#6d5789", "#e0358d"];

    function createFundraisingBars() {
        fundraisingContainer.innerHTML = "";
        barData.forEach((value, i) => {
            const bar = document.createElement("div");
            bar.className = "fundraising-bar";

            const fill = document.createElement("div");
            fill.className = "bar-fill";
            fill.style.background = colors[i];

            const label = document.createElement("span");
            label.className = "bar-label";
            label.textContent = labels[i];
            label.style.color = colors[i] === "#000000" ? "#fff" : "#000";

            const val = document.createElement("span");
            val.className = "bar-value";
            val.textContent = `$${value.toLocaleString()}`;
            val.style.color = colors[i] === "#000000" ? "#fff" : "#000";

            bar.appendChild(fill);
            bar.appendChild(label);
            bar.appendChild(val);
            fundraisingContainer.appendChild(bar);

            // Animate width
            requestAnimationFrame(() => {
                const percent = (value / '{{ $event->fundraising_goal > 0 ? $event->fundraising_goal : 1 }}') * 100;
                fill.style.width = percent + "%";
            });
        });
    }

    // --- Weekly Chart ---
    const ctxWeekly = document.getElementById("weeklyChart").getContext("2d");
    const weeklyChart = new Chart(ctxWeekly, {
        type: "bar",
        data: {
            labels: [
                '{{ $weekly_registrations[0]["day"]}}',
                '{{ $weekly_registrations[1]["day"]}}',
                '{{ $weekly_registrations[2]["day"]}}',
                '{{ $weekly_registrations[3]["day"]}}',
                '{{ $weekly_registrations[4]["day"]}}',
                '{{ $weekly_registrations[5]["day"]}}',
                '{{ $weekly_registrations[6]["day"]}}'
            ],
            datasets: [
                {
                    label: "Registrations",
                    data: zeros(weeklyCost.length),
                    backgroundColor: [
                        "#C9F3B2", // Monday
                        "#B2E1F3", // Tuesday
                        "#F3D1B2", // Wednesday
                        "#D1B2F3", // Thursday
                        "#F3B2C9", // Friday
                        "#B2F3D1", // Saturday
                        "#F3F3B2"  // Sunday
                    ]
                },
                {
                    label: "Donations",
                    data: zeros(weeklyRevenue.length),
                    backgroundColor: "#e0e0e0"
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    enabled: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            animation: {
                duration: 1400,
                easing: 'easeOutBack'
            },
            animations: {
                y: {
                    from: 0
                }
            }
        }
    });

    // --- Animate All on Load ---
    window.addEventListener("load", () => {
        setTimeout(() => {
            donutChart.data.datasets[0].data = donutData.slice();
            donutChart.update();

            createFundraisingBars();

            weeklyChart.data.datasets[0].data = weeklyCost.slice();
            weeklyChart.data.datasets[1].data = weeklyRevenue.slice();
            weeklyChart.update();
        }, 100);
    });
</script>
<!--Pagination-->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const itemsPerPage = 2; // ek page par kitne sections dikhaye
    const container = document.getElementById('all-sections');
    const sections = Array.from(container.getElementsByClassName('new-parti-sec'));
    const totalSections = sections.length;
    const totalPages = Math.ceil(totalSections / itemsPerPage);
    let currentPage = 1;

    const prevBtn = document.getElementById('prev-section');
    const nextBtn = document.getElementById('next-section');
    const pageInfo = document.getElementById('section-page-info');

    function showPage(page) {
        const start = (page - 1) * itemsPerPage;
        const end = start + itemsPerPage;

        sections.forEach((section, index) => {
            section.style.display = (index >= start && index < end) ? 'block' : 'none';
        });

        pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;

        prevBtn.disabled = (currentPage === 1);
        nextBtn.disabled = (currentPage === totalPages);
    }

    prevBtn.addEventListener('click', function() {
        if(currentPage > 1) {
            currentPage--;
            showPage(currentPage);
        }
    });

    nextBtn.addEventListener('click', function() {
        if(currentPage < totalPages) {
            currentPage++;
            showPage(currentPage);
        }
    });

    showPage(currentPage); // initial load
});
</script>

<!--======================================================-->

<!--Existing Old Dynamic Design-->
<main id="main">
<section class="organisation-top">

    <div class="container">

        <h1 class="organ-top">

            WELCOME TO YOUR DASHBOARD

        </h1>

        <div class="organ-top-img">

            <img src="{{ $school->school_logo ?? "" }}" alt="">

        </div>

    </div>

</section>

<section class="eastGreen-sec">

    <div class="container">

        <div class="eastGreen-background">

            <div class="eastGreen-h">

                <h1>

                    {{ $event->event_name ?? "" }}  

                </h1>

            </div>

            <div class="eastGreen-p">

                <p>{{ $event->fundraising_goal_reason ?? "" }}  </p>

            </div>

            <div class="fund-bar">

                <div class="cir-img">

                    <img src="{{ asset('frontend/assets/images/cir-img.png') }}" alt="">

                </div>

                <div class="bar-box">

                    <div class="bar-flex">

                        <span>

                            Funds Raised ${{ $school_donation->funds_raised ?? "" }}

                        </span>

                        <span>

                            Goal ${{ $event->fundraising_goal ?? "" }}

                        </span>

                    </div>

                    <div class="bar">

                        <div class="progress">
                            <div class="progress-bar" style="width: {{ $event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal : $school_donation->funds_raised }}%; background-color:#F32085" role="progressbar" aria-valuenow="{{ $school_donation->funds_raised ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $event->fundraising_goal ?? '' }}"></div>
                        </div>

                    </div>

                </div>

                <div class="bar-star">

                    <img src="{{ asset('frontend/assets/images/star-img.png') }}" alt="">

                </div>

            </div>

            <div class="total-profiles">

                <span>Total Participant profiles:</span>

                <span>{{ $childs->count() ?? 0 }}</span>

            </div>

            <div class="active-fund">

                <span>Active Fundraisers:</span>

                <span> {{ $childs_data->count() ?? 0}} </span>

            </div>

            <div class="eastGreen-btns"> 
                <a href="{{ url('/organisation/?id='. base64_encode($school->id))}}" target="_blank">Fundraising Page</a> 
                <a href="{{ url('/campaign_summary/?id='. base64_encode($school->id))}}">Campaign Summary</a> 
            </div>

        </div>

    </div>

</section>

<section class="merchandise-sec">

    <div class="container">

        <div class="row">

            <div class="col-lg-12 pr-pink-b">

                <div class="row">

                    <div class="col-lg-4">

                        <div class="pr-text">

                            <div class="pr-heading">

                                <h1>Merchandise</h1>

                            </div>

                            <div class="pr-p">

                                <p>Lorem ipsum dolor sit amet consectetur. Tristique orci id ultrices varius non.</p>

                            </div>

                            <div class="pr-btn">

                                <button>SHOP NOW</button>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-8">

                        <!-- Slider main container -->

                        <div class="swiper">

                            <!-- Additional required wrapper -->

                            <div class="swiper-wrapper">

                                <!-- Slides -->

                                <div class="swiper-slide">

                                    <div class="pr-div">

                                        <div class="product-center_img">

                                            <img src="{{ asset('frontend/assets/images/merchan-slide1.png') }}" alt="">

                                        </div>

                                        <div class="pr-select">

                                            <div class="pr-price">

                                                $29.99

                                            </div>

                                            <div class="pr-cart">

                                                <img src="{{ asset('frontend/assets/icons/m-cart.png') }}" alt="">

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="swiper-slide">

                                    <div class="pr-div">

                                        <div class="product-center_img">

                                            <img src="{{ asset('frontend/assets/images/merchan-slide2.png') }}" alt="" style="padding-top:25px">

                                        </div>

                                        <div class="pr-select">

                                            <div class="pr-price">

                                                $29.99

                                            </div>

                                            <div class="pr-cart">

                                                <img src="{{ asset('frontend/assets/icons/m-cart.png') }}" alt="">

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="swiper-slide">

                                    <div class="pr-div">

                                        <div class="product-center_img">

                                            <img src="{{ asset('frontend/assets/images/merchan-slide3.png') }}" alt="" style="padding-top:25px">

                                        </div>

                                        <div class="pr-select">

                                            <div class="pr-price">

                                                $29.99

                                            </div>

                                            <div class="pr-cart">

                                                <img src="{{ asset('frontend/assets/icons/m-cart.png') }}" alt="">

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

</section>

<section class="EventControl-sec">

    <div class="container">

        <div class="row">

            <div class="col-lg-6">

                <div class="event-details">

                    <div class="ed-h">

                        <h1>

                            EVENT DETAILS

                        </h1>

                    </div>

                    <div class="ed-inputs">

                        <div class="ed-flex">

                            <button>EVENT NAME:</button>

                            <input type="text" name="" id="" value="{{ $event->event_name }}" readonly>

                        </div>

                        <div class="ed-flex">

                            <button>Colour Blast Event Date:</button>

                            <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->event_date)->format('d/m/Y') }}" readonly>

                        </div>

                        <div class="ed-flex">

                            <button>registration Close Date:</button>

                            <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->registration_end_date)->format('d/m/Y') }}" readonly>

                        </div>

                        <div class="ed-flex">

                            <button>Organisation Register Close Date:</button>

                            <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->registration_rego_end_date)->format('d/m/Y') }}" readonly>

                        </div>

                        <div class="ed-flex">

                            <button>Merchandise Order Close Date:</button>

                            <input type="text" name="" id="" value="{{ \Carbon\Carbon::parse($school->merch_order_end_date)->format('d/m/Y') }}" readonly>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="control-panels">

                    <div class="cp-h">

                        <h1>

                            CONTROL PANEL

                        </h1>

                    </div>

                    <div class="cp-inputs">

                        <div class="cp-flex">

                            <a href="{{ url('/organisation/?id='.base64_encode($school->id))}}">Fundraising Page</a>

                            <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}">Sponsors Page</a>

                        </div>

                        <div class="cp-flex">

                            <a href="{{ url('/create-website-page?school-id='.base64_encode($school->id))}}">Edit Website</a>

                            <a href="">Update Password & Email</a>

                        </div>

                        <div class="cp-flex">

                            <a href="mailto:?subject=Registration Page link for our event&body=This is the Registration Page link for our event url : {{ url('/student-parent-registrations/?school-id='. base64_encode($school->id)) }}">Email Registration Page Lnik</a>

                            <a style="color:white" id="copyRegistrationlink" data-url="{{ url('student-parent-registrations?school-id='. base64_encode($school->id) ) }}">Registration Link</a>

                        </div>

                        <div class="cp-flex">

                            <a href="{{ url('register-a-fundraiser?school-id='. base64_encode($school->id) ) }}">Register a Fundraiser</a> 
                            <a href="{{ url('sponsor-a-fundraiser?school-id='. base64_encode($school->id) ) }}">Sponsor a Fundraiser</a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="RecentCloses-sec">

    <div class="container">

        <div class="row">

            <div class="col-lg-6">

                <div class="recent-donation">

                    <div class="rd-h">

                        <h1>

                            RECENT DONATIONS

                        </h1>

                    </div>

                    @for($i =0; $i < 5; $i++)
                        <div class="rd-flex">
                            @if(isset($donations[$i]))
                                <input type="text" value="${{ $donations[$i]['selected_amount'] }}" readonly> 
                                @if($donations[$i]['is_anonymous'] == 1)
                                    <input type="text" value="Anonymous" readonly>
                                @else
                                    <input type="text" value="{{ $donations[$i]['first_name'] }} {{ $donations[$i]['last_name'] }}" readonly>
                                @endif
                            @else
                                <input type="text" value="$-" readonly>
                                <input type="text" value="Awaiting Donation" readonly>
                            @endif

                        </div>
                    @endfor 
                </div>

            </div>

            <div class="col-lg-6">

                <div class="suh-fundraising_panel">

                    <div class="main_row" style="justify-content:center">

                        @if($school->fundraising_end_date <= \Carbon\Carbon::today()->toDateString())
                            <div class="text-center">
                                <h1 class="suh-fundraising_panel_heading">FUNDRAISING <br> CLOSED</h1>
                            </div>
                            <div class="text-center">
                                <h1 class="suh-fundraising_panel_heading">{{ \Carbon\Carbon::parse($school->fundraising_end_date)->format('F j, Y') }}</h1>
                            </div>
                        @else
                        
                            <div class="text-center">

                                <h2 class="suh-fundraising_panel_heading">FUNDRAISING CLOSES</h2>

                            </div> 
                            <div class="fundraising_closes_times suh-fundraising_closes_times">

                                <div class="timer_mz">

                                    <div class="timer">

                                        <div class="circle">

                                            <svg>

                                                <circle cx="40" cy="40" r="40" class="progress-ring days-ring" />

                                                <circle cx="40" cy="40" r="40" id="days-circle" class="circle-element"></circle>

                                            </svg>

                                            <div class="count"><span id="days"></span> Days</div>

                                        </div>

                                        <div class="circle">

                                            <svg>

                                                <circle cx="40" cy="40" r="40" class="progress-ring hours-ring" />

                                                <circle cx="40" cy="40" r="40" id="hours-circle" class="circle-element"></circle>

                                            </svg>

                                            <div class="count"><span id="hours"></span> Hrs</div>

                                        </div>

                                        <div class="circle">

                                            <svg>

                                                <circle cx="40" cy="40" r="40" class="progress-ring minutes-ring" />

                                                <circle cx="40" cy="40" r="40" id="minutes-circle" class="circle-element"></circle>

                                            </svg>

                                            <div class="count"><span id="minutes"></span> Min</div>

                                        </div>

                                        <div class="circle">

                                            <svg>

                                                <circle cx="40" cy="40" r="40" class="progress-ring seconds-ring" />

                                                <circle cx="40" cy="40" r="40" id="seconds-circle" class="circle-element"></circle>

                                            </svg>

                                            <div class="count"><span id="seconds"></span> Sec</div>

                                        </div>

                                    </div>

                                </div>



                            </div>

                        @endif

                        <div class="w-100"></div>

                        <div class="col-lg-12 suh-share-page">

                            <p> Share Page </p>

                        </div>

                        <div class="fund-social">

                            <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. base64_encode($school->id))}}">
                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                    <path d="M27.5 27.375H30.625L31.875 22.375H27.5V19.875C27.5 18.5875 27.5 17.375 30 17.375H31.875V13.175C31.4675 13.1213 29.9287 13 28.3037 13C24.91 13 22.5 15.0712 22.5 18.875V22.375H18.75V27.375H22.5V38H27.5V27.375Z" fill="black" />
                                </svg>
                            </a>

                            <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. base64_encode($school->id)) }}">
                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                    <path d="M15.6693 34.8327C15.0276 34.8327 14.4785 34.6044 14.0219 34.1478C13.5654 33.6913 13.3367 33.1418 13.3359 32.4993V18.4993C13.3359 17.8577 13.5646 17.3086 14.0219 16.852C14.4793 16.3955 15.0284 16.1668 15.6693 16.166H34.3359C34.9776 16.166 35.5271 16.3947 35.9844 16.852C36.4418 17.3093 36.67 17.8585 36.6693 18.4993V32.4993C36.6693 33.141 36.441 33.6905 35.9844 34.1478C35.5279 34.6052 34.9784 34.8335 34.3359 34.8327H15.6693ZM25.0026 26.666L15.6693 20.8327V32.4993H34.3359V20.8327L25.0026 26.666ZM25.0026 24.3327L34.3359 18.4993H15.6693L25.0026 24.3327ZM15.6693 20.8327V18.4993V32.4993V20.8327Z" fill="black" />
                                </svg>
                            </a>

                            <a class="social_share" id="copyBtn" data-school_id="{{ $school->id }}" data-type="link" data-url="{{ url('/profile/?'. base64_encode($school->id)) }}">
                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                    <path d="M36.25 21.675C36.237 21.5602 36.2118 21.447 36.175 21.3375V21.225C36.1149 21.0965 36.0347 20.9783 35.9375 20.875L28.4375 13.375C28.3342 13.2778 28.216 13.1976 28.0875 13.1375C28.0502 13.1322 28.0123 13.1322 27.975 13.1375C27.848 13.0647 27.7078 13.0179 27.5625 13H22.5C21.5054 13 20.5516 13.3951 19.8483 14.0983C19.1451 14.8016 18.75 15.7554 18.75 16.75V18H17.5C16.5054 18 15.5516 18.3951 14.8483 19.0983C14.1451 19.8016 13.75 20.7554 13.75 21.75V34.25C13.75 35.2446 14.1451 36.1984 14.8483 36.9017C15.5516 37.6049 16.5054 38 17.5 38H27.5C28.4946 38 29.4484 37.6049 30.1517 36.9017C30.8549 36.1984 31.25 35.2446 31.25 34.25V33H32.5C33.4946 33 34.4484 32.6049 35.1517 31.9017C35.8549 31.1984 36.25 30.2446 36.25 29.25V21.75V21.675ZM28.75 17.2625L31.9875 20.5H30C29.6685 20.5 29.3505 20.3683 29.1161 20.1339C28.8817 19.8995 28.75 19.5815 28.75 19.25V17.2625ZM28.75 34.25C28.75 34.5815 28.6183 34.8995 28.3839 35.1339C28.1495 35.3683 27.8315 35.5 27.5 35.5H17.5C17.1685 35.5 16.8505 35.3683 16.6161 35.1339C16.3817 34.8995 16.25 34.5815 16.25 34.25V21.75C16.25 21.4185 16.3817 21.1005 16.6161 20.8661C16.8505 20.6317 17.1685 20.5 17.5 20.5H18.75V29.25C18.75 30.2446 19.1451 31.1984 19.8483 31.9017C20.5516 32.6049 21.5054 33 22.5 33H28.75V34.25ZM33.75 29.25C33.75 29.5815 33.6183 29.8995 33.3839 30.1339C33.1495 30.3683 32.8315 30.5 32.5 30.5H22.5C22.1685 30.5 21.8505 30.3683 21.6161 30.1339C21.3817 29.8995 21.25 29.5815 21.25 29.25V16.75C21.25 16.4185 21.3817 16.1005 21.6161 15.8661C21.8505 15.6317 22.1685 15.5 22.5 15.5H26.25V19.25C26.25 20.2446 26.6451 21.1984 27.3483 21.9017C28.0516 22.6049 29.0054 23 30 23H33.75V29.25Z" fill="black" />
                                </svg>
                            </a>

                        </div>

                        <div class="col-lg-12 d-flex justify-content-center mt-5">

                            <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button class="suh-btn-sponsor">SPONSORS PAGE</button></a>

                        </div>

                    </div>

                </div>

            </div> <!-- Fundraising Panel End -->

        </div>

    </div>

</section>

<section class="TwoPurple-sec">

    <div class="container">

        <div class="row">

            <div class="col-lg-6">

                <div class="purple-one">

                    <div class="po-h">

                        <h1>

                            CLASS FUNDRAISING <br>

                            LEADERBOARD

                        </h1>

                    </div>

                    @for($i =0; $i < 5; $i++)
                        <div class="po-flex"> 
                            @if(isset($class_donations[$i]))
                                <input type="text" value="${{ $class_donations[$i]->total_amount }}" readonly> 
                                <input type="text" value="{{ $class_donations[$i]->class_name }} " readonly>
                            @else
                                <input type="text" value="$-" readonly>
                                <input type="text" value="Awaiting Donation" readonly>
                            @endif  
                        </div>
                    @endfor 
                </div>

            </div>

            <div class="col-lg-6">

                <div class="purple-two">

                    <div class="pt-h">

                        <h1>

                            FUNDRAISING <br>

                            LEADERBOARD

                        </h1>

                    </div>

                    @for($i =0; $i < 5; $i++)
                        <div class="pt-flex"> 
                            @if(isset($class_donations[$i]))
                                <input type="text" value="{{ $class_donations[$i]->first_name }} {{ substr( $class_donations[$i]->last_name, 0, 1) }}, {{ $class_donations[$i]->class_name }} " readonly>
                                <input type="text" value="${{ $class_donations[$i]->total_amount }}" readonly>  
                            @else
                                <input type="text" value="Awaiting Donation" readonly>
                                <input type="text" value="$-" readonly>
                                
                            @endif  
                        </div>
                    @endfor  
                </div>

            </div>

        </div>

    </div>

</section>

<section class="ResourcesTemplates-sec">

    <div class="container">

        <div class="RT-pink">

            <div class="row">

                <div class="RT-h">

                    <h1>

                        RESOURCES & TEMPLATES

                    </h1>

                </div>

                <div class="RT-flex">

                    <a href="{{ $school->event_flyer}}" target="_blank">Event Flyer & FAQ’s</a>

                    <a href="{{ $school->school_poster_1_a4}}" target="_blank">Poster 1 - A4</a>

                </div>

                <div class="RT-flex">

                    <a href="{{ $school->parent_letter_temp}}" target="_blank">Take Home Letter Template</a>

                    <a href="{{ $school->school_poster_1_a3}}" target="_blank">Poster 1 - A3</a>

                </div>

                <div class="RT-flex">

                    <a href="{{ $school->offline_sponsorship_form}}" target="_blank">Offline Sponsorship Form</a>

                    <a href="{{ $school->school_poster_2_a4}}" target="_blank">Poster 2 - A4</a>

                </div>

                <div class="RT-flex">

                    <a href="{{ $school->sm_image_1}}" target="_blank">Social Media Image 1</a>

                    <a href="{{ $school->school_poster_1_a3}}" target="_blank">Poster 2 - A3</a>

                </div>

                <div class="RT-flex">

                    <a href="{{ $school->sm_image_2}}" target="_blank">Social Media Image 2</a>

                    <a href="{{ $school->offline_sponsorship_form}}" target="_blank">Fundraising Certificate</a>

                </div>

                <div class="RT-flex">

                    <a href="{{ $school->sm_cover_photo}}" target="_blank">Social Media Cover Photo</a>

                    <a href="{{ $school->hf_digital_certificate}}" target="_blank">Highest Fundraiser Award</a>

                </div>

            </div>

        </div>

    </div>

</section>

<section>

    <div class="container">
    <h2 class="tb-h">Reports</h2>
    <div class="row mb-3 suh-report-row">
        <div class="col-md-3">
            <label for="filter_report">Report</label>
            <select id="filter_report" class="form-control">
                <option value="">Select</option> 
                <option value="PROFILE">Profile Report</option> 
                <option value="FULLREPORT">Registration Report</option> 
                <option value="FUNDRAISING">Donation Report</option>
                <option value="PACKING">Packing Report</option>
                <option value="CLASS">Class Group Fundraising Ranking Report</option>
                <option value="STUDENT">Fundraiser Ranking Report</option>
                <option value="SPONSOREDREPORT">Sponsored Participant Report</option>
                <option value="ACTIVEFUNDREPORT">Active Fundraiser Report</option>
            </select>
        </div>
        <div class="col-md-3"> 
            <label for="filterClass">Class Name</label>
            <select id="filterClass" class="form-control">
                <option value="">Select</option> 
                @foreach($child_classes as $class)
                    <option value="{{ $class->class_id }}">{{ $class->class_name }}</option>  
                @endforeach  
            </select>
        </div>
        <div class="col-md-3"> 
            <label for="individual">Individual</label>
            <select id="individual" class="form-control">
                <option value="">Select</option> 
                
            </select>
        </div>
    </div>
    <table id="myTable2" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Participant Profile Name</th>
                <th>Participant First Name</th>
                <th>Participant Last Name</th>
                <th>Participant Nickname</th>
                <th>Participant Tshirt</th>
                <th>Participant Hat</th>
                <th>Participant Class 1 Group</th>
                <th>Participant Class 2 Group</th>
                <th>Participant Class 3 Group</th>
                <th>Participant Class 4 Group</th>
                <th>Amount Raised</th>
                <th>Parent First Name</th>
                <th>Parent Last Name</th>
                <th>Parent Email</th>
                <th>Parent Mobile Number</th> 
            </tr>
        </thead>
        <tbody> </tbody>
    </table>
 
</div>

</section>

<section class="just-blue"></section>

<section>
<div class="container">
    <h2 class="tb-h">Manage Profiles</h2>

    <table id="myTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Title</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Nickname</th>
                <th>Class 1</th>
                <th>Class 2</th>
                <th>Class 3</th>
                <th>Class 4</th>
                <th>Goal</th>
                <th>Page</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody> </tbody>
    </table>
 
</div>

</section>

<section class="eastGreen-sec">

    <div class="container">

        <div class="eastGreen-background" style="height:auto;">

            <div class="participants-h"> 
                <h1 style="margin-top:0px;">{{ $sponsor_page->first_name ?? "Sponsor" }} {{ $sponsor_page->last_name ?? "Page" }}</h1> 
            </div> 
            <div class="row"> 
                <!-- LEFT: Big Image --> 
                <div class="col-lg-5 text-center">
                    <div id="big-image" style="width:175px; height:175px;">
                        <img src="{{ asset('frontend/assets//images/owl-img.png')}}" alt="Selected">
                    </div>
                    <div class="big-image-down">{{ $sponsor_page->first_name ?? "Sponsor" }} {{ $sponsor_page->last_name ?? "Page" }}</div> 
                </div> 
                <!-- RIGHT: Carousel + Form -->  
                <div class="col-lg-7"> 
                    <form>
                            <div class="owl-form">
                                <label class="form-label">Profile Name</label>
                                <input type="text" class="owl-form-control" value="{{ $sponsor_page->first_name ?? 'Sponsor' }} {{ $sponsor_page->last_name ?? 'Page' }}" readonly>
                            </div>
                            <div class="owl-form-row">
                                <div class="owl-form-group">
                                    <label class="form-label">Class Group</label>
                                    <input type="text" class="owl-form-control" value="" readonly>
                                </div>
                                <div class="owl-form-group">
                                    <label class="form-label">Fundraising Goal</label>
                                    <input type="text" class="owl-form-control" value="{{ $event->fundraising_goal ?? '0' }}" readonly>
                                </div>
                            </div> 
                            </div>
                        </form>

                </div>
                
                <div class="col-lg-12 d-flex justify-content-center mt-5"> 
                    <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button class="suh-btn-sponsor">SPONSORS PAGE</button></a>
                </div>
            </div>

        </div>

    </div>

</section>

<section class="pinkSponsor-sec">

    <div class="container">

        <div class="Psponsor-back">

            <div class="ps-heading">

                <h1>RECENT DONATIONS TO SPONSORS PAGE

                </h1>

            </div>

            <div class="ps-inputs">

                @for($i =0; $i < 5; $i++)
                    @if(isset($sponsors[$i]))
                        <div class="Psponsor-flex">
                            <input type="text" value="${{ $sponsors[$i]['sponsor_fee'] }}" readonly> 
                            <input type="text" value="{{ $sponsors[$i]['first_name'] }} {{ $sponsors[$i]['last_name'] }}" readonly>
                        </div>
                    @else
                        <div class="Psponsor-flex">
                            <input type="text" value="$-" readonly>
                            <input type="text" value="Awaiting Donation" readonly>
                        </div>
                    @endif 
                @endfor 
            </div>

            <div class="pSponsor-btn">

                <button>Donation List</button>

            </div>

        </div>

    </div>

</section>

<section class="big-Purple">

    <div class="participants-h">

        <h1>PARTICIPANTS registered TO <br> ORGANISATION</h1>

    </div>
    @if($first_child != null)
        <div class="container"> 
            <div class="row">

                <!-- LEFT: Big Image --> 
                <div class="col-lg-5 text-center">
                    <div id="big-image">
                        <img src="{{ $first_child->avatar ?? '' }}" alt="Selected">
                    </div>
                    <div class="big-image-down"  id="child_name">{{ $first_child->first_name ?? "" }} {{ $first_child->last_name ?? "" }}</div>
                    <button class="edit-btn pageid-open-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">EDIT</button>
                </div> 
                <!-- RIGHT: Carousel + Form -->  
                <div class="col-lg-7"> 
                    <div class="owl-carousel owl-theme mb-4">
                        @foreach($childs as $child)
                            <div class="item" data-child-id="{{ $child->id ?? "" }}" 
                            data-child-name="{{ $child->first_name ?? '' }} {{ $child->last_name ?? '' }}"  
                            data-child-fname="{{ $child->first_name ?? '' }}" 
                            data-child-lname="{{ $child->last_name ?? '' }}" 
                            data-child-class_1="{{ $child->class_1_name ?? '' }}"
                            data-child-class_2="{{ $child->class_2_name ?? '' }}"
                            data-child-nickname="{{ $child->nickname ?? '' }}"
                            data-child-fundraising_goal="{{ $child->fundraising_goal ?? '' }}"
                            data-child-tshirt_size="{{ $child->tshirt_size ?? '' }}"
                            data-child-hat_size="{{ $child->hat_size ?? '' }}"
                            data-child-funds_raised="{{ $child->funds_raised ?? '' }}"
                            data-child-facebook_count="{{ $child->facebook_count ?? '' }}"
                            data-child-email_count="{{ $child->email_count ?? '' }}"
                            data-child-link_count="{{ $child->link_count ?? '' }}"
                            data-child-donation_count="{{ $child->donation_count ?? '' }}" 
                            data-full="{{ $child->avatar ?? '' }}"  
                            data-child_profile_url="{{ $child->child_profile_url ?? '' }}"  >

                                <img src="{{ $child->avatar ?? '' }}" />
                                {{ $child->first_name ?? "" }} {{ $child->last_name ?? "" }}
                            </div>
                        @endforeach  
                    </div> 
                        
                     

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Child Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form method="POST" action="{{ route('updateChild') }}">
                                    <div class="modal-body">
                                        @csrf
                                        <div class="pageid-popup-box">
                                            <label>Page ID</label>
                                            <br><br>
                                            <label>Fundraising Goal</label>
                                            <input type="text" name="fundraising_goal" id="fundraising_goal_input" value="{{ $first_child->fundraising_goal ?? '' }}" class="pageid-popup-input" />
                                            <input type="hidden" name="child_id" id="child_id_input" value="{{ $first_child->id ?? '' }}">
                                            <input type="hidden" name="updatefrom" id="updatefrom" value="school">
                                            
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="pageid-popup-update" type="submit">UPDATE</button>
                                    </div>
                                </form> 
                            </div>
                        </div>
                    </div>

                    <!-- Form -->

                    <form>
                            <div class="owl-form">
                                <label class="form-label">Profile Name</label>
                                <input type="text" class="owl-form-control" id="name" value="{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}">
                            </div>
                            <div class="owl-form-row">
                                <div class="owl-form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="owl-form-control" id="fname" value="{{ $first_child->first_name ?? '' }}">
                                </div>
                                <div class="owl-form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="owl-form-control" id="lname" value="{{ $first_child->last_name ?? '' }}">
                                </div>
                            </div>
                            <div class="owl-form-row">
                                <div class="owl-form-group">
                                    <label class="form-label">Class/Group</label>
                                    <input type="text" class="owl-form-control" id="class_1" value="{{ $first_child->class_1_name ?? '' }}">
                                </div>
                                <div class="owl-form-group">
                                    <label class="form-label">Nickname</label>
                                    <input type="text" class="owl-form-control" id="nickname" value="{{ $first_child->nickname ?? '' }}">
                                </div>
                            </div>
                            <div class="owl-form-row">
                                <div class="owl-form-group">
                                    <label class="form-label">Class/Group</label>
                                    <input type="text" class="owl-form-control" id="class_2" value="{{ $first_child->class_2_name ?? '' }}">
                                </div>
                                <div class="owl-form-group">
                                    <label class="form-label">FUNDRAISING GOAL</label>
                                    <input type="text" class="owl-form-control" id="fundraising_goal" value="${{ $first_child->fundraising_goal ?? '' }}">
                                </div>
                            </div>
                        </form>

                </div>

                <div class="col-lg-12">

                    <h3 class="suh-column_heading">

                        MERCHANDISE ORDER

                    </h3>

                </div>

                <form method="POST" action="{{ route('updateChild') }}">
                    @csrf
                    @if($school->merch_order_end_date <= \Carbon\Carbon::today()->toDateString() || ($first_child != null && $first_child->tshirt_size == null && $first_child != null && $first_child->hat_size == null)) 
                        @php   
                            $disable = "disabled=disabled"; 
                        @endphp
                    @endif
                    <div class="row">
                        <div class="col-lg-4 text-center"> 
                            <button class="suh-btn-pink" {{ $disable ?? "" }}>CHANGE SIZE</button>
                            <input type="hidden" name="child_id" id="child_id_merch" value="{{ $first_child != null ?  $first_child->id : '' }}">
                            <input type="hidden" name="updatefrom" id="updatefrom" value="school">
                        </div> 
                        <div class="col-lg-4"> 
                            <label class="owl-form-label">T-Shirt</label> 
                            <select class="c-dropdown dropdown-select" name="tshirt_size" id="tshirt_size" {{ $disable ?? "" }}>
                                <option value="">Choose</option>
                                <option value="Size 5" {{ $first_child != null && $first_child->tshirt_size == 'Size 5' ? 'selected=selected' : "" }}>Size 5</option>
                                <option value="Size 7" {{ $first_child != null  && $first_child->tshirt_size == 'Size 7' ? 'selected=selected' : "" }}>Size 7</option>
                                <option value="Size 9" {{ $first_child != null  && $first_child->tshirt_size == 'Size 9' ? 'selected=selected' : "" }}>Size 9</option>
                                <option value="Size 12" {{ $first_child != null  && $first_child->tshirt_size == 'Size 12' ? 'selected=selected' : "" }}>Size 12</option>
                                <option value="Size Xs" {{ $first_child != null  && $first_child->tshirt_size == 'Size Xs' ? 'selected=selected' : "" }}>Size Xs</option>
                                <option value="Size S" {{ $first_child != null  && $first_child->tshirt_size == 'Size S' ? 'selected=selected' : "" }}>Size S</option>
                                <option value="Size M" {{ $first_child != null  && $first_child->tshirt_size == 'Size M' ? 'selected=selected' : "" }}>Size M</option>
                            </select> 
                        </div>
                        <div class="col-lg-4"> 
                            <label class="owl-form-label">Bucket Hat</label>
                            <select class="c-dropdown dropdown-select" name="hat_size" id="hat_size" {{ $disable ?? "" }}> 
                                <option value="">Choose</option> 
                                <option value="2" {{ $first_child != null && $first_child->hat_size == '2' ? 'selected=selected' : "" }}>2</option> 
                                <option value="3" {{ $first_child != null  && $first_child->hat_size == '3' ? 'selected=selected' : "" }}>3</option> 
                                <option value="4" {{ $first_child != null  && $first_child->hat_size == '4' ? 'selected=selected' : "" }}>4</option> 
                            </select> 
                        </div>
                    </div>
                </form> 
            </div>
        </div>

        <section class="SpBlue-sec">

            <div class="container">

                <div class="sponsor-blue">

                    <div class="spsp-text">

                        <h1 id="purple_name">{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}</h1>

                        <p>We are fundraising this year to be able to build a new building for our senior school.

                        </p>

                    </div>

                    <div class="spsp-btn">
                        
                        <a id="profile_url" href="{{ url('/profile/?'.$school->campaign_name.'/'.$first_child->child_profile_url)}}"><button>PROFILE PAGE</button></a>

                    </div>

                    <div class="fund-bar blue-fund-bar">

                        <div class="cir-img" style="background:transparent;">

                            <img id="profile_page_image" src="{{ $first_child->avatar ?? '' }}" alt="">

                        </div>

                        <div class="bar-box">

                            <div class="bar-flex blue-bar-flex">

                                <span>

                                    Funds Raised $<span id="child_raised">{{ $first_child_donations_count ?? 0 }}</span>

                                </span>

                                <span>

                                    Goal $<span id="child_goal">{{ $first_child->fundraising_goal ?? 0 }}</span>

                                </span>

                            </div>

                            <div class="bar"> 
                                <div class="progress">
                                    <div class="progress-bar" style="width: {{ $first_child->fundraising_goal > 0 ? ($first_child_donations_count * 100) / $first_child->fundraising_goal : $first_child_donations_count }}%; background-color:#F32085" role="progressbar" aria-valuenow="{{ $first_child_donations_count ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $first_child->fundraising_goal ?? '' }}"></div>
                                </div> 
                            </div>

                        </div>

                        <div class="bar-star">

                            <img src="{{ asset('frontend/assets/icons/white-star.png') }}" alt="">

                        </div>

                    </div>

                </div>

            </div>

        </section>
    @endif
        

    <section class="gp-purple-sec">

        <div class="container">

            <div class="row">

                <div class="col-lg-6">

                    <div class="gp-green">

                        <div class="gp-text">

                            <h1>INCENTIVE STARS</h1>

                            <p>

                                Fundraisers are highly appreciated and rewarded for their efforts.

                                The value of the gift card credit increases as the funds raised

                                reach higher milestones.

                            </p>

                        </div>

                        <div class="gp-star">

                            <span>

                                <img src="{{ asset('frontend/assets/images/yellow-star.png') }}" alt="">

                            </span>

                            <span>

                                <img src="{{ asset('frontend/assets/images/yellow-star.png') }}" alt="">

                            </span>

                        </div>

                        <div class="gp-card-text">

                            <h1>GIFT CARD CREDIT <br>

                                EARNED <span> $ </span> 0.00

                            </h1>

                        </div>

                    </div>

                </div>

                <div class="col-lg-6"> 
                    <div class="gp-pink"> 
                        <div class="gp-pink-text"> 
                            <h1>RECENT DONATIONS TO <br> 
                                Sponsors Page 
                            </h1> 
                        </div> 
                        <div class="gp-inputs"> 
                            @for($i =0; $i < 5; $i++)
                                @if(isset($first_child_donations[$i]))
                                    <div class="gp-flex">
                                        <input type="text" value="${{ $first_child_donations[$i]['selected_amount'] }}" readonly> 
                                        @if($first_child_donations[$i]['is_anonymous'] == 1)
                                            <input type="text" value="Anonymous" readonly>
                                        @else
                                            <input type="text" value="{{ $first_child_donations[$i]['first_name'] }} {{ $first_child_donations[$i]['last_name'] }}" readonly>
                                        @endif 
                                    </div>
                                @else
                                    <div class="gp-flex">
                                        <input type="text" value="$-" readonly>
                                        <input type="text" value="Awaiting Donation" readonly>
                                    </div>
                                @endif 
                            @endfor
                        </div> 
                        <div class="gp-btn"> 
                            <button>Donation List</button> 
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="trouble-sec">

        <div class="container">

            <div class="tr-h">

                <h1>trouble using or <br>

                    accessing our site?

                </h1>

            </div>

            <div class="tr-p">

                <p>• We recommend using Chrome, Firefox or Safari as your browser. If using other browsers, results may be unpredictable.

                </p>

                <p>• Try clearing your browsing history (data/cache) and restarting your computer or device.</p>

                <p>• You may need to allow pop-ups in your browser settings.

                </p>

                <p>• If you need further assistance, please lodge a support request and our team will reach out to assist you.

                </p>

            </div>

            <div class="tr-btn">

                <button>USE SUPPORT</button>

            </div>

        </div>

    </section>

     
</section>
</main> 

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script src="{{ asset('frontend/assets/js/main.js')}}"></script>

<script> 

    $(document).ready(function() {

        $('#myTable').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            autoWidth: false,
            ajax: {
                url: '{{ route("ajax.profiles") }}',
                data: function (d) {
                    d.school_id = '{{ $school->id }}';  
                },
            }, 
            columns: [
                { data: 0 },
                { data: 1 },
                { data: 2 },
                { data: 3 },
                { data: 4 },
                { data: 5 },
                { data: 6 },
                { data: 7 },
                { data: 8 },
                { data: 9 },
                { data: 10 },
                // ...other columns
            ]
        });

        $('#myTable2').DataTable({
            processing: true,
            serverSide: true, 
            scrollX: true,
            ordering: false,
            autoWidth: false,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    title: 'Profile Report', // This is the worksheet name
                    filename: 'Profile Report ' + new Date().toISOString().slice(0,10)
                },
                {
                    extend: 'pdfHtml5',
                    title: 'Profile Report',
                    filename: 'Profile Report '+ new Date().toISOString().slice(0,10) // No .pdf needed
                },
                {
                    extend: 'print',
                    title: 'Profile Report' // This is the print title, no filename option for print
                }
            ],
            ajax: {
                url: '{{ route("ajax.reporting") }}',
                data: function (d) {
                    d.school_id = '{{ $school->id }}';  
                },
            },
            columns: [
                { data: 0 },
                { data: 1 },
                { data: 2 },
                { data: 3 },
                { data: 4 },
                { data: 5 },
                { data: 6 },
                { data: 7 },
                { data: 8 },
                { data: 9 },
                { data: 10 },
                { data: 11 },
                { data: 12 },
                { data: 13 },
                { data: 14 },  
                // ...other columns
            ]
        }); 
  
        function loadReport(url, columns) {
            if ($.fn.DataTable.isDataTable('#myTable2')) {
                $('#myTable2').DataTable().clear().destroy();
                $('#myTable2 thead').empty(); // clear old headers
            }

            // build headers dynamically
            let headerHtml = '<tr>';
            columns.forEach(col => {
                headerHtml += `<th>${col.title}</th>`;
            });
            headerHtml += '</tr>';
            $('#myTable2 thead').html(headerHtml);

            // re-init datatable
            $('#myTable2').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                ordering: false,
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        title: 'Profile Report', // This is the worksheet name
                        filename: 'Profile Report ' + new Date().toISOString().slice(0,10)
                    },
                    {
                        extend: 'pdfHtml5',
                        title: 'Profile Report',
                        filename: 'Profile Report '+ new Date().toISOString().slice(0,10) // No .pdf needed
                    },
                    {
                        extend: 'print',
                        title: 'Profile Report' // This is the print title, no filename option for print
                    }
                ],
                ajax: {
                    url: url,
                    data: function (d) {
                        d.school_id = '{{ $school->id }}';
                        d.class_name = $('#filterClass').val();
                        d.individual = $('#individual').val();  
                    },
                },
                columns: columns,
                responsive: true,
                autoWidth: false
            });
        }

        // Example usage:
        $('#filter_report').on('change', function () {
            loadAllReports();
        });
         
        $('#individual').on('change', function () {
            loadAllReports();
        });
            
        function loadAllReports() {
            var report_type = $('#filter_report').val() ? $('#filter_report').val() : "PROFILE"; 
            if(report_type == "PROFILE"){
                loadReport("{{ route('ajax.reporting') }}", [
                    { data: 0, title: 'Participant Profile Name' },
                    { data: 1, title: 'Participant First Name' },
                    { data: 2, title: 'Participant Last Name' }, 
                    { data: 3, title: 'Participant Nickname' }, 
                    { data: 4, title: 'Participant Tshirt' }, 
                    { data: 5, title: 'Participant Hat' }, 
                    { data: 6, title: 'Participant Class 1 Group' }, 
                    { data: 7, title: 'Participant Class 2 Group' }, 
                    { data: 8, title: 'Participant Class 3 Group' }, 
                    { data: 9, title: 'Participant Class 4 Group' }, 
                    { data: 10, title: 'Amount Raised' }, 
                    { data: 11, title: 'Parent First Name' }, 
                    { data: 12, title: 'Parent Last Name' }, 
                    { data: 13, title: 'Parent Email' }, 
                    { data: 14, title: 'Parent Mobile Number' }, 
                ]);
            }else if(report_type == "FULLREPORT"){
                loadReport("{{ route('ajax.reporting') }}", [
                    { data: 11, title: 'Parent First Name' }, 
                    { data: 12, title: 'Parent Last Name' }, 
                    { data: 13, title: 'Parent Email' }, 
                    { data: 14, title: 'Parent Mobile Number' },
                    { data: 15, title: 'Event Name' },
                    { data: 0, title: 'Participant Profile Name' },
                    { data: 1, title: 'Participant First Name' },
                    { data: 2, title: 'Participant Last Name' },   
                    { data: 6, title: 'Participant Class 1 Group' }, 
                    { data: 7, title: 'Participant Class 2 Group' }, 
                    { data: 8, title: 'Participant Class 3 Group' }, 
                    { data: 9, title: 'Participant Class 4 Group' }, 
                    { data: 4, title: 'Tshirt Order' }, 
                    { data: 5, title: 'Hat Order' },  
                    { data: 16, title: 'Registration Creation Date' } 
                ]);
            }else if(report_type == "FUNDRAISING"){
                loadReport("{{ route('ajax.donatereporting') }}", [ 
                    { data: 0, title: 'Participant Profile Name' },
                    { data: 1, title: 'Participant First Name' },
                    { data: 2, title: 'Participant Last Name' },   
                    { data: 6, title: 'Participant Class 1 Group' }, 
                    { data: 7, title: 'Participant Class 2 Group' }, 
                    { data: 8, title: 'Participant Class 3 Group' }, 
                    { data: 9, title: 'Participant Class 4 Group' }, 
                    { data: 15, title: 'Event Name' },
                    { data: 17, title: 'List of Donors' }, 
                    { data: 10, title: 'Donation' },  
                    { data: 18, title: 'Refunded Donation' },  
                    { data: 19, title: 'Business Name' },  
                    { data: 20, title: 'Website' },  
                    { data: 21, title: 'Donation Dates' },  
                    { data: 22, title: 'Refund Date/Time' },  
                    { data: 23, title: 'Bank Chargeback List' },  
                    { data: 24, title: 'Bank Chargeback Amount' } 
                ]);
            }else if(report_type == "PACKING"){
                loadReport("{{ route('ajax.reporting') }}", [ 
                    { data: 0, title: 'Participant Profile Name' },
                    { data: 1, title: 'Participant First Name' },
                    { data: 2, title: 'Participant Last Name' },   
                    { data: 3, title: 'Participant Nickname' },   
                    { data: 6, title: 'Participant Class 1 Group' },
                    { data: 4, title: 'Tshirt Order' }, 
                    { data: 5, title: 'Hat Order' },  
                ]);
            }else if(report_type == "CLASS"){
                loadReport("{{ route('ajax.class_fundraising_reporting') }}", [   
                    { data: 0, title: 'Participant Class Group' },
                    { data: 1, title: 'Total Funds Raised' }, 
                ]);
            }else if(report_type == "STUDENT"){
                loadReport("{{ route('ajax.reporting') }}", [
                    { data: 1, title: 'Participant First Name' },
                    { data: 2, title: 'Participant Last Name' },    
                    { data: 6, title: 'Participant Class 1 Group' }, 
                    { data: 7, title: 'Participant Class 2 Group' }, 
                    { data: 8, title: 'Participant Class 3 Group' }, 
                    { data: 9, title: 'Participant Class 4 Group' }, 
                    { data: 10, title: 'Amount Raised' },
                    { data: 0, title: 'Participant Profile Name' }   
                ]);
            }else if(report_type == "SPONSOREDREPORT"){
                loadReport("{{ route('ajax.reporting') }}", [
                    { data: 0, title: 'Participant Profile Name' },
                    { data: 1, title: 'Participant First Name' },
                    { data: 2, title: 'Participant Last Name' }, 
                    { data: 3, title: 'Participant Nickname' }, 
                    { data: 4, title: 'Participant Tshirt' }, 
                    { data: 5, title: 'Participant Hat' }, 
                    { data: 6, title: 'Participant Class 1 Group' }, 
                    { data: 7, title: 'Participant Class 2 Group' }, 
                    { data: 8, title: 'Participant Class 3 Group' }, 
                    { data: 9, title: 'Participant Class 4 Group' }, 
                    { data: 10, title: 'Amount Raised' }, 
                    { data: 11, title: 'Parent First Name' }, 
                    { data: 12, title: 'Parent Last Name' }, 
                    { data: 13, title: 'Parent Email' }, 
                    { data: 14, title: 'Parent Mobile Number' }, 
                    { data: 16, title: 'Date Time' }, 
                ]);
            }else if(report_type == "ACTIVEFUNDREPORT"){
                loadReport("{{ route('ajax.donatereporting') }}", [
                    { data: 0, title: 'Participant Profile Name' },
                    { data: 1, title: 'Participant First Name' },
                    { data: 2, title: 'Participant Last Name' }, 
                    { data: 3, title: 'Participant Nickname' }, 
                    { data: 4, title: 'Participant Tshirt' }, 
                    { data: 5, title: 'Participant Hat' }, 
                    { data: 6, title: 'Participant Class 1 Group' }, 
                    { data: 7, title: 'Participant Class 2 Group' }, 
                    { data: 8, title: 'Participant Class 3 Group' }, 
                    { data: 9, title: 'Participant Class 4 Group' }, 
                    { data: 10, title: 'Amount Raised' }, 
                    { data: 11, title: 'Parent First Name' }, 
                    { data: 12, title: 'Parent Last Name' }, 
                    { data: 13, title: 'Parent Email' }, 
                    { data: 14, title: 'Parent Mobile Number' }, 
                ]);
            }
        }

        $('#filterClass').on('change', function () {
            loadAllReports();
            var class_id = $('#filterClass').val();
            var school_id = '{{ $school->id }}';
            $.ajax({
                url: '{{ route("ajax.get_class_child")}}',
                type: 'POST',
                data: { class_id: class_id, school_id: school_id, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if(response){ 
                        let childs = response.childs;
                        let html = '<option value="">Select</option>';
                        for(var i =0; i < childs.length; i++){ 
                            if(typeof childs[i] !== 'undefined' && childs[i] !== null ){
                                let child = childs[i];
                                html += '<option value="'+child.id+'">'+child.first_name+' '+child.last_name+'</option>';
                            } 
                        }
                        $('#individual').empty();
                        $('#individual').html(html);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error); // Handle errors
                }
            });
        });

        
        $('.owl-carousel').owlCarousel({

            items:  '{{ $childs->count() < 4 ? $childs->count() : 4 }}',

            loop: true,

            margin: 10,

            nav: false, // arrows not needed here

            dots: true, // ✅ this enables the dots

            autoplay: false,

            autoplayTimeout: 3000,

            responsive: {

                0: {

                    items: 2

                },

                768: {

                    items: '{{ $childs->count() < 3 ? $childs->count() : 3 }}'

                },

                992: {

                    items: '{{ $childs->count() < 4 ? $childs->count() : 4 }}'

                }

            }

        });



        // Change big image on click

        $('.owl-carousel .item').click(function() {
            let fullImg = $(this).attr('data-full');
            let id = $(this).attr('data-child-id');
            let name = $(this).attr('data-child-name');
            let fname = $(this).attr('data-child-fname');
            let lname = $(this).attr('data-child-lname');
            let class_1 = $(this).attr('data-child-class_1');
            let class_2 = $(this).attr('data-child-class_2'); 
            let nickname = $(this).attr('data-child-nickname');
            let fundraising_goal = $(this).attr('data-child-fundraising_goal');
            let tshirt_size = $(this).attr('data-child-tshirt_size');
            let hat_size = $(this).attr('data-child-hat_size');
            let funds_raised = $(this).attr('data-child-funds_raised');
            let facebook_count = $(this).attr('data-child-facebook_count');
            let email_count = $(this).attr('data-child-email_count');
            let link_count = $(this).attr('data-child-link_count');
            let donation_count = $(this).attr('data-child-donation_count');
            let child_profile_url = $(this).attr('data-child_profile_url');
            console.log(tshirt_size);
            $('#big-image img').attr('src', fullImg);
            $('#child_name').text(name);
            
            $('#name').val(name);
            $('#fname').val(fname);
            $('#lname').val(lname);
            $('#class_1').val(class_1);
            $('#class_2').val(class_2);
            $('#nickname').val(nickname);
            $('#fundraising_goal').val(fundraising_goal); 

            $('#fundraising_goal_input').val(fundraising_goal);
            $('#child_id_input').val(id);

            $('#merch_fname').text(fname);
            $('#merch_lname').text(lname); 

            $('#purple_name').text(name);
            let url = '{{ url("/profile/?") }}' + '{{ $school->campaign_name }}' + '/' + child_profile_url;
            $('#profile_url').attr('href', url);
            $('#profile_page_image').attr('src', fullImg);

            $('#donation_name').text(name);

            $('#tshirt_size option').prop('selected', false);
            $('#hat_size option').prop('selected', false);
            $('#child_id_merch').val(id);
            $('#tshirt_size').val(tshirt_size);
            $('#hat_size').val(hat_size);
            
            funds_raised = funds_raised ? funds_raised : 0;
            fundraising_goal = fundraising_goal ? fundraising_goal : 0;
            $('#child_raised').text(funds_raised);
            $('#child_goal').text(fundraising_goal);
            $('.progress-bar').attr('aria-valuenow', funds_raised);
            $('.progress-bar').attr('aria-valuemax', fundraising_goal);
            $('.progress-bar').css('width', (funds_raised * 100) / fundraising_goal + '%');


            if(hat_size == '' && tshirt_size == ''){ 
                $('#tshirt_size').prop('disabled', true);
                $('#hat_size').prop('disabled', true);
                $('.suh-btn-pink').prop('disabled', true);
            }else if(tshirt_size == ''){
                $('#tshirt_size').prop('disabled', true);
            } else if(hat_size == ''){ 
                $('#hat_size').prop('disabled', true);
            } 

            var school_id = '{{ $school->id }}';
            $.ajax({
                url: '{{ url("get_donations")}}',
                type: 'POST',
                data: { child_id: id, school_id : school_id, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if(response){
                        console.log(response.donations);
                        let donations = response.donations;
                        let html = '';
                        for(var i =0; i < 5; i++){
                            if(typeof donations[i] !== 'undefined' && donations[i] !== null ){
                                let donation = donations[i];
                                html += '<div class="gp-flex">'+
                                            '<input type="text" name="" id="" value="$'+donation.selected_amount+'">'+
                                            '<input type="text" name="" id="" value="'+donation.first_name+' '+donation.last_name+'">'+
                                        '</div>';
                            } else {
                                html += '<div class="gp-flex">'+
                                            '<input type="text" name="" id="" value="$-">'+
                                            '<input type="text" name="" id="" value="Awaiting Donation">'+
                                        '</div>';
                            }
                        }
                        $('.gp-inputs')
                        $('.gp-inputs').html(html);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error); // Handle errors
                }
            });

        });


    });

</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var swiper = new Swiper('.swiper', {

        loop: true,

        centeredSlides: true,

        navigation: {

            nextEl: '.swiper-button-next',

            prevEl: '.swiper-button-prev',

        },

        breakpoints: {

            1280: {

                slidesPerView: 3,

                spaceBetween: 50

            },

            1100: {

                slidesPerView: 3,

                spaceBetween: 10

            },

            768: {

                slidesPerView: 2,

                spaceBetween: 8

            },

            480: {

                slidesPerView: 1,

                spaceBetween: 5

            }

        }

    });
});

    $(document).ready(function() {
        // Set the end date/time for the sale
        var endDate = new Date("{{ $school->fundraising_end_date.' 23:59:59' }}").getTime(); 
        // Update countdown every second
        var timer = setInterval(function() {
            var now = new Date().getTime();
            var distance = endDate - now;

            if (distance < 0) {
                clearInterval(timer);
                $("#countdown").text("Sale Closed!");
                return;
            }

            // Time calculations
            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000); 
             
            $('#days').text(days);
            $('#hours').text(hours);
            $('#minutes').text(minutes);
            $('#seconds').text(seconds);

        }, 1000); 

        $('#copyBtn').click(function () {
            var link = $('#copyBtn').attr('data-url');
            // Create a temporary input to copy
            var tempInput = $("<input>");
            $("body").append(tempInput);
            tempInput.val(link).select();
            document.execCommand("copy");
            tempInput.remove();

        });

        $('#copyRegistrationlink').click(function () {
            var link = $('#copyRegistrationlink').attr('data-url');
            // Create a temporary input to copy
            var tempInput = $("<input>");
            $("body").append(tempInput);
            tempInput.val(link).select();
            document.execCommand("copy");
            tempInput.remove();

        });


        $('.social_share').click(function(){
            
            var school_id = $(this).attr('data-school-id');
            var type = $(this).attr('data-type');
            
            $.ajax({
                url: '{{ route("social_share")}}',
                type: 'POST',
                data: { child_id: child_id, type: type, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    return true;
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error); // Handle errors
                }
            });
        });
    }); 
      
</script>

@endsection
