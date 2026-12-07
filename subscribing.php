<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>

 <!DOCTYPE html> 
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="index, follow">
    <link href="https://fonts.googleapis.com/css2?family=Rokkitt:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Bakbak+One&display=swap" rel="stylesheet" />
    <title>Biunisio - You are subscribed to the newsletter!</title>
    <meta property="og:title" content="Biunisio - You are subscribed to the newsletter!" />
    <meta property="og:image" content="brand.png" />
    
    <meta property="og:description" content="Biunisio - You are subscribed to the newsletter!" />
    <meta name="description" content="Biunisio - You are subscribed to the newsletter!" />
    <link rel="stylesheet" href="css/bootstrap-icons.css" />
    <link rel="stylesheet" href="css/bootstrap.min.css"  />

    

    <link rel="shortcut icon" href="brand.png" type="image/x-icon" />
    <style>

      :root {

        --bg-col-1: #00a83f;
        --bg-col-2: #09376a;
        --bg-col-3: #d44d53;
        --bg-col-4: #539ff1;
        --bg-col-5: #6b285b;

        --block-bg-1: #0c0d0d;
        --block-bg-2: #141615;
        --block-bg-3: #1c1f1e;
        --block-bg-4: #242826;
        --block-bg-5: #2d302f;

        --box-bg-1: #3d4240;
        --box-bg-2: #454b49;
        --box-bg-3: #4d5451;
      }


      body{
          direction: ltr;
          font-family: 'Mate', sans-serif !important;
          font-size:  18px;
          margin: 0;
          padding: 0;
      }
      .content-block p{
        margin-bottom: 5px;
        text-indent: 3ch;
    }
    .content-block h2{
        font-weight: 500;
        text-align: center;
        margin-bottom:  28px;
    } 
    .content-block table, .content-block a{
        word-break: break-word;
        color: inherit;
    }

    .sectionpriv {
      padding: 85px 0px;
        color: white;
        background-color: var(--box-bg-2);
    }
      .filt {
       height: auto;
        object-fit: cover;
        opacity: 0.4;

      }
      .carousel-control-next {
        display: none;
      }
      .carousel-control-prev {
        display: none;
      }

      .box {
        background-color: var(--box-bg-2);
      }

      .box2 {
        background-size: cover;
        background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url(assets/img/bg-2026-11-28_18-09-190.jpg);
      }
      .box3 {
        background-size: cover;
        background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url(assets/img/bg-2026-11-28_18-09-191.jpg);
      }


    

      .bg {
        background-color: var(--bg-col-1);
      }

      .bg-none {
        background-color: transparent !important;
      }

      .btn-1, .btn-2, .btn-3, .btn-4, .btn-5 {
        display: inline-block !important;
        margin-top: 30px !important;
        margin-bottom: 0rem !important;
      }

      .btn-1 {
        text-decoration: none;
        appearance: button;
        background-color: var(--bg-col-1);
        border: solid transparent;
        border-radius: 16px;
        border-width: 0 0 4px;
        box-sizing: border-box;
        color: #FFFFFF;
        cursor: pointer;
        display: inline-block;
        font-size: 15px;
        font-weight: 500;
        letter-spacing: .8px;
        line-height: 20px;
        margin: 0;
        outline: none;
        overflow: visible;
        padding: 14px 19px 9px;
        text-align: center;
        text-transform: uppercase;
        touch-action: manipulation;
        transform: translateZ(0);
        transition: filter .2s;
        user-select: none;
        -webkit-user-select: none;
        vertical-align: middle;
        white-space: nowrap;
      }

      .btn-1 :after {
        background-clip: padding-box;
        background-color: var(--bg-col-1);
        border: solid transparent;
        border-radius: 16px;
        border-width: 0 0 4px;
        bottom: -4px;
        content: "";
        left: 0;
        position: absolute;
        right: 0;
        top: 0;
        z-index: -1;
      }

      .btn-1:active, .btn-1:focus {
        user-select: auto;
      }

      .btn-1:hover:not(:disabled) {
        filter: brightness(1.1);
        color: white;
      }

      .btn-1:disabled {
        cursor: auto;
      }

      .btn-1:active:after {
        border-width: 0 0 0px;
      }

      .btn-1:active {
        padding-bottom: 10px;
      }


      .btn-2 {
        text-decoration: none;
        background-color: var(--bg-col-1);
        padding: 14px 30px;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 2px;
        cursor: pointer;
        border-radius: 10px;
        border: 2px dashed var(--bg-col-1);
        box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;
        transition: .4s;
        }

        .btn-2 span:last-child {
        display: none;
        }

        .btn-2:hover {
        transition: .4s;
        border: 2px dashed var(--bg-col-1);
        background-color: #fff;
        color: var(--bg-col-1);
        }

        .btn-2:active {
        background-color: var(--bg-col-1);
        }


        .btn-3 {
          padding: 13px 19px;
          text-decoration: none;
          font-family: monospace;
          background-color: #f3f7fe;
          color: var(--bg-col-1);
          border: none;
          border-radius: 8px;
          transition: .3s;
        }

        .btn-3:hover {
          background-color: var(--bg-col-1);
          box-shadow: 0 0 0 5px var(--bg-col-1);
          color: #fff;
        }

        .btn-4 {
          position: relative;
          font-size: 17px;
          text-transform: uppercase;
          text-decoration: none;
          padding: 1em 2.5em;
          display: inline-block;
          border-radius: 6em;
          transition: all .2s;
          border: none;
          font-family: inherit;
          font-weight: 500;
          color: black;
          background-color: white;
          }

          .btn-4:hover {
            color: black;
          transform: translateY(-3px);
          box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
          }

          .btn-4:active {
          transform: translateY(-1px);
          box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
          }

          .btn-4::after {
          content: "";
          display: inline-block;
          height: 100%;
          width: 100%;
          border-radius: 100px;
          position: absolute;
          top: 0;
          left: 0;
          z-index: -1;
          transition: all .4s;
          }

          .btn-4::after {
          background-color: var(--bg-col-1);
          }

          .btn-4:hover::after {
          transform: scaleX(1.4) scaleY(1.6);
          opacity: 0;
          }

          .btn-5 {
            text-decoration: none;
          padding: 15px 25px;
          border: unset;
          border-radius: 15px;
          color: #212121;
          z-index: 1;
          background: #e8e8e8;
          position: relative;
          font-weight: 500;
          font-size: 17px;
          -webkit-box-shadow: 4px 8px 19px -3px rgba(0,0,0,0.27);
          box-shadow: 4px 8px 19px -3px rgba(0,0,0,0.27);
          transition: all 250ms;
          overflow: hidden;
          }

          .btn-5::before {
          content: "";
          position: absolute;
          top: 0;
          left: 0;
          height: 100%;
          width: 0;
          border-radius: 15px;
          background-color: var(--bg-col-1);
          z-index: -1;
          -webkit-box-shadow: 4px 8px 19px -3px var(--bg-col-1);
          box-shadow: 4px 8px 19px -3px var(--bg-col-1);
          transition: all 250ms
          }

          .btn-5:hover {
          color: #e8e8e8;
          }

          .btn-5:hover::before {
          width: 100%;
          }


          header {
            background-size: cover;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("assets/img/bg-2026-11-28_18-09-192.jpg");
          }

      .main-header {
        color: white;
        position: relative;
        padding: 0;
      }

      .logo-and-menu {
        position: absolute;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        padding: 18px 0;
      }

      .logo-and-name {
        display: flex;
      }

      .logo {
        height: auto;
        margin: auto 0;
        width: 50px;
      }

      .logo img {
        width: 100%;
      }

      .name {
        height: auto;
        margin: auto 0;
        padding-left: 10px;
        font-size: 30px;
      }

      .main-menu-list {
        text-align: center;
        display: flex;
      }

      .nav-li {
        display: block;
        margin: auto 0;
        flex: 1;
        padding: 10px;
        list-style: none;
      }

      .nav-li a, .cont a {
        text-decoration: none;
        color: white;
      }

      .cont {
        display: flex;
        height: auto;
        margin: auto 0;
        padding: 5px;
      }

      .icon-head {
        height: auto;
        margin: auto 18px auto 0;
        transition: 0.5s;
        border-radius: 3px;
        background-color: var(--bg-col-1);
      }

      .icon-head:hover {
        transform: rotateY(180deg);
      }

      .icon-box {
        width: 55px;
        height: 45px;
        margin: auto;
      }

      .icon-box svg {
        display: block;
        width: 35px;
        height: 35px;
        margin: 11px auto;
      }

      .phone {
        display: block;
        height: auto;
        margin: auto 0;
      }

      .phone p {
        margin-bottom: 5px;
      }

      .phone-title {
        font-size: 15px;
      }

      .a-phone {
        font-weight: 500;
        font-size: 22px;
      }

      #dropdownMenu {
        width: 100%;
        display: none;
        position: relative;
        top: 0;
        left: 0;
        background-color: #ffffff;
      }

      #dropdownMenu nav {
        border: 2px solid #ffffff;
      }

      #dropdownMenu nav a {
        text-decoration: none;
        color: black;
      }

      .nav-li1 {
        list-style: none;
        transition: 0.5s;
        border-bottom: 1px solid #333;
      }

      .nav-li1-1 {
        list-style: none;
      }

      #dropdownMenu .nav-li1 > a,
      #dropdownMenu .nav-li1-1 > a {
        display: block;
        padding: 10px;
      }

      .burger-menu {
        display: none;
        width: 35px;
        height: 22px;
        margin: auto 10px;
      }

      .line {
        display: block;
        width: 100%;
        height: 5px;
        margin-bottom: 3px;
        background-color: #ffffff;
        border-bottom: 1px solid #333;
        border-radius: 5px;
      }

      .header-title {
        position: absolute;
        z-index: 1;
        top: 50%;
        left: 50%;
        width: 60%;
        padding: 50px 0;
        transform: translate(-50%,-50%);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
      }

      .carousel-control-next, .carousel-control-prev {
        width: 4%;
      }

      .header-title h1 {
        font-size: 32px;
        font-weight: 500;
      }

      .main-block {
        padding: 0;
      }

      .services {
        display: flex;
        flex-wrap: wrap;
        padding-top: 150px;
        color: white;
      }

      .serv-title {
        padding:  24px 0 50px;
      }

      .serv-title h2, .about-title h2 {
        font-weight: 500;
      }

      .serv-block {
        display: flex;
        flex-wrap: wrap;
      }

      .block1 {
        flex: 1;
        padding: 35px 30px 30px;
        margin: 0 18px 30px;
        border-radius: 4px;
        background-color: var(--block-bg-1);
        font-size: 22px;
      }

      .icon1 svg {
        width: 80px;
        height: 80px;
      }

      .empty {
        height: 3px;
        width: 30%;
        background-color: var(--bg-col-1);
        margin: 35px 0;
      }

      .about-us {
        display: flex;
        align-items: center;
        
        padding-top: 150px;
        color: white;
        flex-direction: row;
      }
      .slider1 {
        min-height: 100vh;
      }
      .carousel-inner {
        min-height: 100vh;
      }
      .carousel-item {
        padding: 350px 0;
      }
      .block-about {
        flex: 1;
        margin-top: 50px;
      }

      .img-vec {
        flex: 1;
        padding: 0 50px;
      }

      .img-vec img {
        display: block;
        width: 80%;
        margin: 0 auto;
      }

      .about-title {
        padding: 18px 0 30px;
      }

      .video {
        padding-top: 100px;
      }

      .video-player {
        width: 100%;
      }

      .main-cont {
        display: flex;
        flex-wrap: wrap;
        padding-top: 150px;
        flex-direction: row;
      }

      .main-text {
        color: white;
      }

      .main-text h2 {
        font-weight: 500;
      }

      .price {
        text-align: left;
        font-style: italic;
        font-size: 30px;
      }

      .main-text, .main-img {
        flex: 1;
        margin: 0 30px 30px;
      }

      .main-img img {
        width: 100%;
        display: block;
        margin: 0 auto;

      }

      .cause {
        padding-top: 150px;
        color: white;
      }

      .cause-title {
        padding-bottom: 30px;
        text-align: left;
      }

      .cause-title h2 {
        font-weight: 500;
      }

      .cause-block {
        display: flex;
        flex-wrap: wrap;
      }

      .block2 {
        text-align: center;
        flex: 1;
        padding: 18px;
        margin: 18px;
        border-radius: 4px;
        background-color: var(--block-bg-1);
        font-size: 22px;
      }

      .gallery {
        padding-top: 150px;
        color: white;
      }

      .block-gallery {
        display: flex;
      }

      .title-gallery {
        padding-bottom: 30px;
        text-align: left;
      }

      .title-gallery h2 {
        font-weight: 500;
      }

      .block3 {
        margin-bottom: 30px;
      }

      .block3 img {
        width: 100%;
        height: 100%;
        border-radius: 4px;
      }

      .tariff {
        display: flex;
        flex-wrap: wrap;
        color: white;
        padding: 150px 0;
      }

      .tariff-block {
        flex: 1;
        text-align: center;
        padding: 18px;
        margin: 10px;
        border-radius: 4px;
        background-color: var(--block-bg-1);
      }

      .tariff-name {
        font-size: 30px;
      }

      .tariff-month {
        font-weight: 500;
        font-size: 32px;
      }


      .tarif1 {
        border-top: 1px solid white;
        margin-bottom: 0rem;
        padding: 28px 0;
      }

      .tariff-block a {
        width: 100%;
      }

      .stats {
        display: flex;
        flex-wrap: wrap;
      }

      .block4 {
        flex: 1;
        color: white;
        text-align: center;
        margin: 150px 0;
      }

      .block4 svg {
        width: 50px;
        height: 50px;
      }

      .block4 h2 {
        padding: 18px 0 10px;
        font-weight: 500;
        font-size: 37px;
      }
      .rezonans-full {
        padding-bottom: 50px;
      }
      .form-and-question {
        display: flex;
        flex-wrap: wrap;
        padding-top: 100px;
      }

      .form, .question {
        flex: 1;
        margin: 0 50px;
        color: white;
      }

      .form-title, .question-title {
        padding: 35px 0;
      }

      .form-title h2, .question-title h2 {
        color: white;
        font-weight: 500;
      }

      .input-field_column--part {
        color: #111;
              border-radius: 4px;
              border: 0.5px solid #bbb;
              margin-bottom: 15px !important;
              padding: 10px 18px;
              background-color: var(--box-bg-2);
            }

            input::placeholder {
              color: white;
            }

            .textarea-field_column--part {
              color: white;
              min-height: 150px;
              border-radius: 4px;
              border: 0.5px solid #bbb;
              padding: 10px 18px;
              background-color: var(--box-bg-2);
            }

            textarea::placeholder {
              color: white;
            }

            label {
              color: white;
            }

            .form-check {
              display: flex;
              padding: 16px;
            }

            .form-check label {
              display: block;
              text-align: center;
              padding: 0 10px;
            }

            .form-check a {
              color: white;
            }

            #check-inp {
              width: auto;
              margin: 0;
            }

            .block-form input, textarea {
              margin: 0 auto;
              width: 100%;
            }

      .block5 {
        border: 1px solid gray;
        margin-bottom: 30px;
        border-radius: 4px;
      }

      .quest {
        border: 1px solid gray;
        border-radius: 4px;
        padding: 10px;
        display: flex;
        justify-content: space-between;
      }

      h4 {
        padding-right: 10px;
        margin-bottom: 0rem;
      }

      .toggleIcon {
        cursor: pointer;
        width: 35px;
        height: 35px;
        background-color: var(--bg-col-1);;
        border-radius: 4px;
        margin: auto 0;
      }

      .toggleIcon svg {
        width: 35px;
        display: block;
        margin: auto 0;
        height: 100%;
      }

      .answer {
        display: none;
        padding: 10px;
      }

      .worker {
        display: flex;
        flex-wrap: wrap;
        padding-top: 150px;
      }

      .title-work {
        width: 100%;
        padding-bottom: 50px;
        text-align: left;
      }

      .title-work h2 {
        color: white;
        font-weight: 500;
      }

      .block6 {
        flex: 1;
        margin: 0 10px;
      }

      .img-work img {
        width: 100%;
        border-radius: 4px 4px 0 0;
      }

      .name-work {
        padding: 18px 10px;
        text-align: center;
        border-radius: 0px 0px 4px 4px;
        color: #ffffff;
        background-color: var(--block-bg-1);
      }

      .name-work h4 {
        
        padding-bottom: 10px;
        font-weight: 500;
      }

      .name-work p {
        margin-bottom: 0rem;
      }

      .main-foot {
        display: flex;
        flex-direction: column;
        padding: 150px 0 0;
      }

      .news {
        padding: 50px 30px;
        margin-bottom: -140px;
        z-index: 1;
        color: white;
        border-radius: 4px;
        background-color: var(--bg-col-1);
      }

      .news-title-btn {
        display: flex;
        flex-wrap: wrap;
      }

      .news-title, .news-btn {
        flex: 1;
        margin: 0 30px;
      }

      .news-title h2 {
        color: white;
        padding-bottom: 18px;
        font-weight: 500;
      }

      .news-title p {
        margin-bottom: 0rem;
      }

      .news-btn input {
        width: 100%;
        border: 0.5px solid white;
        background-color: white;
      }

      .news-btn input::-webkit-input-placeholder {
        color: #888;
      }

      .btn-form {
        color: white;
        margin-top: 10px;
        background-image: none;
        background-color: var(--block-bg-3) !important;
      }

      .foot {
        padding: 220px 0 50px;
        background-color: var(--block-bg-1);
      }

      .foot-box {
        display: flex;
        flex-wrap: wrap;
      }

      .foot-logo {
        color: white;
      }

      .foot-logo p {
        padding-top: 18px;
        margin-bottom: 0rem;
      }

      .foot-logo, .foot-menu, .foot-cont {
        flex: 1;
        margin: 0 18px;
      }

      .foot-menu h2 {
        text-align: center;
        color: white;
        font-weight: 500;
      }

      .foot-menu nav {
        flex-direction: column;
      }

      .foot-cont h2 {
        color: white;
        padding-bottom: 10px;
        font-weight: 500;
      }

      .block7 {
        margin-bottom: 30px;
      }

      .block7 svg {
        width: 30px;
        height: 30px;
        color: var(--bg-col-1);
      }

      .block7 p {
        display: inline;
      }

      .a-phone, .a-email, .adres {
        color: white;
        text-decoration: none;
        padding-left: 10px;
      }

      .block7 {
        padding-left: 10px;
        font-size: 0.85em;
        line-height: 1.5;
        color: white;
        opacity: 0.8;
      }

      .pr {
        background-color: var(--block-bg-1);
      }

      .privacy-foot {

        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        padding: 30px 10px;
      }

      .privacy-foot a {
        color: white;
        text-decoration: none;
      }



      @media (max-width: 1200px) {

        .name {
          font-size: 22px;
        }

        .nav-li {
          padding: 5px;
        }

        .icon-box {
          width: 45px;
          height: 35px;
        }

        .icon-box svg {
          width: 25px;
          height: 25px;
        }

        .a-phone {
          font-size: 15px;
        }

        .header-title h1 {
          font-size: 30px;
        }

        .block1 {
          margin: 0 75px 30px;
        }



      }

      @media (max-width: 991px) {
        .form-and-question {
          flex-direction: column;
        }

        .main-header {
          background-color: var(--bg-col-1);
        }

        .logo-and-menu {
          position: relative;
        }

        .main-menu {
          display: none;
        }

        .cont {
          display: none;
        }


        .burger-menu {
          display: block;
        }

        .header-title {
          width: 75%;
        }

        .header-title h1 {
          font-size: 30px;
        }

        .block1 {
          margin: 0 40px 30px;
        }

        .about-us {
          flex-direction: column;
        }

        .block4 {
          margin: 100px 75px 50px;
        }

        .form, .question {
          margin: 0 20px;
        }

        .block6 {
          margin: 0 60px 20px;
        }

        .foot {
          padding: 220px 0 30px;
        }

        .news {
          margin-bottom: -160px;
        }

        .btn-form {
          width: 100%;
        }

        .foot-logo, .foot-menu, .foot-cont {
          margin: 0 60px 30px;
        }

        .foot-cont {
          text-align: center;
        }

        .main-cont {
          flex-direction: column;
        }

        .img-vec img {
          width: 70%;
        }

        .tariff {
          flex-direction: column;
        }

      }

      @media(max-width: 767px) {
        .foot-box {
          flex-direction: column;
        }
        .news-title-btn {
          flex-direction: column;
        }
       .worker {
        flex-direction: column;
       }

        .header-title {
          width: 85%;
        }

        .btn-1 {
          width: 65%;
        }

        .header-title h1 {
          font-size: 24px;
        }

        .block1 {
          margin: 0 40px 30px;
        }

        .block6 {
          margin: 0 30px 20px;
        }

        .foot {
          padding: 300px 0 0;
        }

        .news {
          margin-bottom: -240px;
        }

        .news-btn {
          margin: 50px 50px 0;
        }

        .foot-logo, .foot-menu, .foot-cont {
          margin: 0 60px 50px;
        }

        .main-img img {
          width: 100%;
        }

        .tariff {
          flex-direction: column
        }
        .serv-block {
          flex-direction: column;
        }

      }

      @media(max-width: 575px) {
        .privacy-foot {
          flex-direction: column;
        }
        .cause-block {
          flex-direction: column;
        }
        
        .header-title {
          width: 100%;
          padding: 0 40px;
        }

        .header-title h1 {
          font-size: 22px;
        }

        .btn-1 {
          width: 100%;
          text-align: center;
          display: block;
          letter-spacing: 1px;
          padding: 10px 6px;
        }

        .block1 {
          margin: 0 10px 30px;
        }

        .img-vec {
          padding: 0 20px;
        }

        .block4 {
          margin: 50px;
        }

        .form, .question {
          margin: 0 10px;
        }

        .block6 {
          margin: 0 10px 20px;
        }

        .news {
          padding: 50px 0;
        }

        .foot-box {
          flex-direction: column;
        }

        .foot-logo, .foot-menu, .foot-cont {
          margin: 0 0 50px;
        }

        .form-and-question {
          padding: 100px 0;
        }
        .privacy-foot a {
          text-align: center;
        }
      }



    
.company-id{display:inline-block;margin-top:.7em;font-size:.82em;opacity:.72;letter-spacing:.04em;line-height:1.5;text-decoration:none;cursor:default;pointer-events:none;flex-shrink:0;max-width:100%;}.company-id-wrap{flex-shrink:0;max-width:100%;}
</style>

    
  </head>
  <body>

    <style>:root {
  --primary-color: #6a0dad;
  --text-color: #333;
  --bg-color: #fff;
  --border-color: #eee;
  --shadow-color: rgba(0, 0, 0, 0.1);
  --toggle-bg-off: #ccc;
  --toggle-bg-on: var(--primary-color);
  --toggle-circle: #fff;
}

.cookie-consent-modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.6);
  z-index: 1000;
  justify-content: center;
  align-items: center;
  padding: 15px;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.cookie-consent-box {
  background-color: var(--bg-color);
  border-radius: 12px;
  box-shadow: 0 10px 30px var(--shadow-color);
  width: 100%;
  max-width: 550px;
  max-height: 90vh;
  overflow-y: auto;
  color: var(--text-color);
  display: flex;
  flex-direction: column;
  transform: scale(0.95);
  opacity: 0;
  transition: transform 0.3s ease-out, opacity 0.3s ease-out;
}

.cookie-consent-modal.show .cookie-consent-box {
  transform: scale(1);
  opacity: 1;
}

.cookie-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 25px;
  border-bottom: 1px solid var(--border-color);
  background-color: var(--primary-color);
  color: #fff;
  border-top-left-radius: 12px;
  border-top-right-radius: 12px;
}

.cookie-title {
  font-size: clamp(1.2rem, 2.5vw, 1.6rem);
  margin: 0;
  font-weight: 600;
}

.cookie-close-btn {
  background: none;
  border: none;
  color: #fff;
  font-size: 1.8rem;
  cursor: pointer;
  line-height: 1;
  padding: 0;
  transition: transform 0.2s ease;
}

.cookie-close-btn:hover {
  transform: rotate(90deg);
}

.cookie-body {
  padding: 25px;
  flex-grow: 1;
}

.cookie-intro-text {
  font-size: clamp(0.9rem, 2vw, 1rem);
  line-height: 1.6;
  margin-bottom: 15px;
}

.cookie-intro-text a {
  color: var(--primary-color);
  text-decoration: none;
  font-weight: 500;
}

.cookie-intro-text a:hover {
  text-decoration: underline;
}

.cookie-settings-panel {
  margin-top: 20px;
  border-top: 1px solid var(--border-color);
  padding-top: 20px;
  display: none;
}

.cookie-settings-panel.active {
  display: block;
}

.cookie-category {
  margin-bottom: 20px;
}

.category-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.category-title {
  font-size: clamp(1rem, 2.2vw, 1.2rem);
  font-weight: 600;
  margin: 0;
}

.category-description {
  font-size: clamp(0.85rem, 1.8vw, 0.95rem);
  line-height: 1.5;
  color: #666;
}

.toggle-switch {
  position: relative;
  display: inline-block;
  width: 45px;
  height: 25px;
}

.toggle-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: var(--toggle-bg-off);
  transition: 0.3s;
  border-radius: 25px;
}

.slider:before {
  position: absolute;
  content: '';
  height: 19px;
  width: 19px;
  left: 3px;
  bottom: 3px;
  background-color: var(--toggle-circle);
  transition: 0.3s;
  border-radius: 50%;
}

input:checked + .slider {
  background-color: var(--toggle-bg-on);
}

input:focus + .slider {
  box-shadow: 0 0 1px var(--toggle-bg-on);
}

input:checked + .slider:before {
  transform: translateX(20px);
}

.cookie-actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-end;
  gap: 10px;
  padding: 20px 25px;
  border-top: 1px solid var(--border-color);
  background-color: #f9f9f9;
  border-bottom-left-radius: 12px;
  border-bottom-right-radius: 12px;
}

.cookie-actions button {
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: clamp(0.9rem, 2vw, 1rem);
  font-weight: 500;
  transition: background-color 0.2s ease, transform 0.2s ease;
  flex-grow: 1;
  min-width: 120px;
}

.cookie-actions button:hover {
  transform: translateY(-2px);
}

.cookie-actions .btn-primary {
  background-color: var(--primary-color);
  color: #fff;
}

.cookie-actions .btn-primary:hover {
  background-color: #5a0a9a;
}

.cookie-actions .btn-secondary {
  background-color: #e0e0e0;
  color: var(--text-color);
}

.cookie-actions .btn-secondary:hover {
  background-color: #d0d0d0;
}

.cookie-actions .btn-link {
  background: none;
  color: var(--primary-color);
  text-decoration: underline;
  order: -1;
  flex-grow: 0;
}

.cookie-actions .btn-link:hover {
  color: #5a0a9a;
  transform: none;
}

@media (max-width: 768px) {
  .cookie-consent-box {
    max-width: 95%;
  }
  .cookie-header, .cookie-body, .cookie-actions {
    padding: 15px 20px;
  }
  .cookie-actions {
    flex-direction: column;
    gap: 8px;
  }
  .cookie-actions button {
    width: 100%;
    min-width: unset;
  }
  .cookie-actions .btn-link {
    order: unset;
  }
}

@media (max-width: 480px) {
  .cookie-consent-box {
    border-radius: 8px;
  }
  .cookie-header {
    padding: 12px 15px;
  }
  .cookie-title {
    font-size: 1.1rem;
  }
  .cookie-close-btn {
    font-size: 1.5rem;
  }
  .cookie-body {
    padding: 15px;
  }
  .cookie-intro-text {
    font-size: 0.85rem;
  }
  .category-title {
    font-size: 1rem;
  }
  .category-description {
    font-size: 0.8rem;
  }
  .cookie-actions {
    padding: 12px 15px;
  }
  .cookie-actions button {
    font-size: 0.85rem;
    padding: 8px 15px;
  }
}</style>
<div id="cookie-consent-modal" class="cookie-consent-modal">
  <div class="cookie-consent-box">
    <div class="cookie-header">
      <h2 class="cookie-title">We value your privacy</h2>
      <button class="cookie-close-btn">&times;</button>
    </div>
    <div class="cookie-body">
      <p class="cookie-intro-text">We use cookies to enhance your browsing experience, personalize content and ads, provide social media features, and analyze our traffic. By clicking 'Accept All', you consent to our use of cookies. For more information, please read our <a href="cookiePolicy.html" target="_blank">Cookie Policy</a>.</p>
      <div class="cookie-settings-panel">
        <h3 class="cookie-title">Cookie Settings</h3>
        <div class="cookie-category">
          <div class="category-header">
            <h4 class="category-title">Necessary Cookies</h4>
            <label class="toggle-switch">
              <input type="checkbox" id="toggle-necessary" checked disabled>
              <span class="slider"></span>
            </label>
          </div>
          <p class="category-description">These cookies are essential for the website to function properly and cannot be switched off in our systems. They are usually only set in response to actions made by you which amount to a request for services, such as setting your privacy preferences, logging in or filling in forms.</p>
        </div>
        <div class="cookie-category">
          <div class="category-header">
            <h4 class="category-title">Analytics Cookies</h4>
            <label class="toggle-switch">
              <input type="checkbox" id="toggle-analytics">
              <span class="slider"></span>
            </label>
          </div>
          <p class="category-description">These cookies allow us to count visits and traffic sources so we can measure and improve the performance of our site. They help us to know which pages are the most and least popular and see how visitors move around the site. If you do not allow these cookies we will not know when you have visited our site, and will not be able to monitor its performance.</p>
        </div>
        <div class="cookie-category">
          <div class="category-header">
            <h4 class="category-title">Marketing Cookies</h4>
            <label class="toggle-switch">
              <input type="checkbox" id="toggle-marketing">
              <span class="slider"></span>
            </label>
          </div>
          <p class="category-description">These cookies may be set through our site by our advertising partners. They may be used by those companies to build a profile of your interests and show you relevant adverts on other sites. They do not store directly personal information, but are based on uniquely identifying your browser and internet device. If you do not allow these cookies, you will experience less targeted advertising.</p>
        </div>
      </div>
    </div>
    <div class="cookie-actions">
      <button class="btn-primary" id="accept-all-btn">Accept All</button>
      <button class="btn-secondary" id="reject-all-btn">Reject All</button>
      <button class="btn-primary" id="save-preferences-btn">Save Preferences</button>
      <button class="btn-link" id="manage-preferences-btn">Manage Preferences</button>
    </div>
  </div>
</div>
<script>document.addEventListener('DOMContentLoaded', () => {
  const modal = document.getElementById('cookie-consent-modal');
  const cookieBox = modal.querySelector('.cookie-consent-box');
  const acceptAllBtn = document.getElementById('accept-all-btn');
  const rejectAllBtn = document.getElementById('reject-all-btn');
  const savePreferencesBtn = document.getElementById('save-preferences-btn');
  const managePreferencesBtn = document.getElementById('manage-preferences-btn');
  const closeBtn = modal.querySelector('.cookie-close-btn');
  const settingsPanel = modal.querySelector('.cookie-settings-panel');
  const toggleAnalytics = document.getElementById('toggle-analytics');
  const toggleMarketing = document.getElementById('toggle-marketing');

  const COOKIE_STORAGE_KEY = 'cookie_preferences';

  const defaultPreferences = {
    necessary: true,
    analytics: false,
    marketing: false
  };

  const saveCookiePreferences = (preferences) => {
    localStorage.setItem(COOKIE_STORAGE_KEY, JSON.stringify(preferences));
    hideModal();
  };

  const loadCookiePreferences = () => {
    const storedPreferences = localStorage.getItem(COOKIE_STORAGE_KEY);
    return storedPreferences ? JSON.parse(storedPreferences) : null;
  };

  const hideModal = () => {
    cookieBox.classList.remove('show');
    modal.classList.remove('show');
    setTimeout(() => {
      modal.style.display = 'none';
    }, 300);
  };

  const showModal = () => {
    modal.style.display = 'flex';
    setTimeout(() => {
      modal.classList.add('show');
      cookieBox.classList.add('show');
    }, 10);
    const preferences = loadCookiePreferences() || defaultPreferences;
    toggleAnalytics.checked = preferences.analytics;
    toggleMarketing.checked = preferences.marketing;
  };

  const cookiePreferences = loadCookiePreferences();

  if (!cookiePreferences) {
    showModal();
  }

  acceptAllBtn.addEventListener('click', () => {
    const preferences = {
      necessary: true,
      analytics: true,
      marketing: true
    };
    saveCookiePreferences(preferences);
  });

  rejectAllBtn.addEventListener('click', () => {
    const preferences = {
      necessary: true,
      analytics: false,
      marketing: false
    };
    saveCookiePreferences(preferences);
  });

  savePreferencesBtn.addEventListener('click', () => {
    const preferences = {
      necessary: true,
      analytics: toggleAnalytics.checked,
      marketing: toggleMarketing.checked
    };
    saveCookiePreferences(preferences);
  });

  managePreferencesBtn.addEventListener('click', () => {
    settingsPanel.classList.toggle('active');
    managePreferencesBtn.textContent = settingsPanel.classList.contains('active') ? '{cookie_15}' : '{cookie_14}';
  });

  closeBtn.addEventListener('click', () => {
    const currentPreferences = loadCookiePreferences();
    if (!currentPreferences) {
      const preferences = {
        necessary: true,
        analytics: false,
        marketing: false
      };
      saveCookiePreferences(preferences);
    } else {
      hideModal();
    }
  });
});</script>
    <a name="home"></a>
    <header class="container-fluid main-header">
      <div class="container head-box">
        <div class="container logo-and-menu">
          <div class="logo-and-name">
            <div class="logo">
              <img src="brand.png" alt="" />
            </div>
            <div class="name">Biunisio</div>
          </div>
          <div class="main-menu">
            <nav class="main-menu-list">
                <ul style="display: contents;">
              <li class="nav-li">
                <a href="./#home" class="menu-a">Home</a>
              </li>
              <li class="nav-li">
                <a href="./#service" class="menu-a">Our Services</a>
              </li>
              
              <li class="nav-li">
                <a href="./#gallery" class="menu-a">Gallery</a>
              </li>
               
              <li class="nav-li">
                <a href="./#worker" class="menu-a">Our People</a>
              </li>
              
                            </ul>
              </nav>
          </div>

           <div class="cont">
            <div class="icon-head">
              <div class="icon-box">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-telephone-inbound"
                  viewBox="0 0 16 16"
                >
                  <path
                    d="M15.854.146a.5.5 0 0 1 0 .708L11.707 5H14.5a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 1 0v2.793L15.146.146a.5.5 0 0 1 .708 0zm-12.2 1.182a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"
                  />
                </svg>
              </div>
            </div>
            <div class="phone">
              <p class="phone-title">Call me</p>
              <p><a href="tel:9075068996" class="a-phone">9075068996</a></p>
            </div>
          </div> 
          <div class="burger-menu">
            <div class="func" onmousedown="toggleMenuVisibility()">
              <span class="line"></span>
              <span class="line"></span>
              <span class="line"></span>
            </div>
          </div>
        </div>
      </div>
      <div id="dropdownMenu">
        <nav class="container">
                <ul style="display: contents;">
          <li class="nav-li1"><a href="./#home" class="menu-a">Home</a></li>
          <li class="nav-li1"><a href="./#service" class="menu-a">Our Services</a></li>
           
          <li class="nav-li1-1"><a href="./#worker" class="menu-a">Our People</a></li>
                        </ul>
              </nav>
      </div>
      <div class="slider1">
        <div
          id="carouselExampleControlsNoTouching"
          class="carousel slide"
          data-bs-touch="false"
          data-bs-interval="false"
        >
          <div class="carousel-inner">
            <div class="carousel-item active">
              <div class="header-title">
                <h1>Curated Minimalist Furniture for Modern Living Spaces</h1>
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-discountcx-banner{
		margin: 0px;
		padding: 0px;
		font-family: 'Rokkitt', sans-serif;
		width: 100%;
		font-size: 18px;
		padding: 250px 0px;
	}
	.bodyClass1-discountcx-banner{
		background: #ffffff;
		color: #ffffff;
	}
	.bodyClass2-discountcx-banner{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-discountcx-banner{
		background: #fff;
		color: #111;
	}
	.wrapage-block-discountcx-banner{
		background-size: 100%;
		width: 100%;
	}
	.box_main-discountcx-banner{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-discountcx-banner h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-discountcx-banner p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-discountcx-banner{
		text-align: start;
	}
	.mainBlock-discountcx-banner ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-discountcx-banner ul>li span{
		font-weight: bold;
	}
	.mainBlock-discountcx-banner{
		max-width: 839px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-discountcx-banner .cBlock-discountcx-banner{
		text-align: start;
	}

	.bodyClass3-discountcx-banner .mainBlock-discountcx-banner{
		background: none;
		border-top: 2px dashed #ffe6e6;
		border-bottom: 2px dashed #ffe6e6;
	}
	.bodyClass2-discountcx-banner .mainBlock-discountcx-banner{
		background: #230338;
		color: #fff !important;
		box-shadow: 0px 0px 20px #230338;
	}
	.bodyClass2-discountcx-banner .mainBlock-discountcx-banner p{
		color: #fff !important;
	}
	.bodyClass1-discountcx-banner .mainBlock-discountcx-banner{
		background: #009D77;
		color: #ffffff;
		border-left: 3px solid #0D7377;
	}
	.bodyClass1-discountcx-banner .mainBlock-discountcx-banner p{
		color: #ffffff !important;
	}
	.order-discountcx-banner{
		font-size: 20px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-discountcx-banner p{
			padding: 0px 15px;
		  }
		  .box_main-discountcx-banner h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-discountcx-banner{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-discountcx-banner{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-discountcx-banner" id="mainWrapp-discountcx-banner">


	<div class="wrapage-block-discountcx-banner">
		<div class="box_main-discountcx-banner">
			<div class="mainBlock-discountcx-banner">
				<p>Greetings and welcome to our vibrant community!</p>
<p>What Comes Next?</p>
<p>You're on the verge of receiving a verification email. Please take a moment to inspect your inbox (and peek into the 'Spam' or 'Junk' folders should it seem missing).</p>
<p>Our forthcoming newsletters will be brimming with the freshest updates, special deals, upcoming events, and member-only exclusives.</p>
<p>Should queries or insights arise, we're only a message away. Your input is highly valued and always welcomed.</p>
<p>A Helpful Hint:</p>
<p>Consider adding our email to your contacts; this ensures our future communications grace your inbox directly, bypassing the 'Spam' or 'Promotions' folders.<br>
We're thrilled to count you among us! Brace for a trove of engaging and beneficial content ahead.</p>
<p class="cBlock-discountcx-banner">With our warmest regards!</p>
			</div>
		</div>
	</div>


</div>



    <footer class="container-fluid box main-foot">
      <div class="container news">
        <div class="news-title-btn">
          <div class="news-title">
            <h2>Newsletter 10% discount</h2>
            <p>Receive our news and new offers, products and more and get a discount on your next order</p>
          </div>
          <div class="news-btn">
             <form method="post" action="{thx-page-newsletter}">
              <input required
                type="email"
                name="email"
                class="input-field_column--part"
                placeholder="Mailing address"
              />
              <button type="submit" class="btn-1 btn-form"> I want to subscribe </button>
            </form>
          </div>
        </div>
      </div>
      <div class="container-fluid foot">
        <div class="container foot-box">
          <div class="foot-logo">
            <div class="logo-and-name">
              <div class="logo">
                <img src="brand.png" alt="" />
              </div>
              <div class="name">Biunisio</div>
            </div>
            <p>We are dedicated to transforming your living space into a sanctuary of calm, ensuring that every piece we curate brings lasting beauty and functionality to your home.</p>
          </div>
          <div class="foot-menu">
            <h2>Menu</h2>
            <nav class="main-menu-list">
                <ul style="display: contents;">
              <li class="nav-li">
                <a href="./#home" class="menu-a">Home</a>
              </li>
              <li class="nav-li">
                <a href="./#service" class="menu-a">Our Services</a>
              </li>
              
              <li class="nav-li">
                <a href="./#gallery" class="menu-a">Gallery</a>
              </li>
               
              <li class="nav-li">
                <a href="./#worker" class="menu-a">Our People</a>
              </li>
              
                            </ul>
              </nav>
          </div>
          
          <div class="foot-cont">
            <h2>Contacts</h2>
            <div class="block7">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                fill="currentColor"
                class="bi bi-telephone-inbound"
                viewBox="0 0 16 16"
              >
                <path
                  d="M15.854.146a.5.5 0 0 1 0 .708L11.707 5H14.5a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 1 0v2.793L15.146.146a.5.5 0 0 1 .708 0m-12.2 1.182a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"
                />
              </svg>
              <a href="tel:9075068996" class="a-phone">9075068996</a>
            </div>
            <div class="block7">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                fill="currentColor"
                class="bi bi-envelope"
                viewBox="0 0 16 16"
              >
                <path
                  d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"
                />
              </svg>
              <a href="mailto:help@biunisio.info" class="a-email">help@biunisio.info</a>
            </div>
            <div class="block7">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                fill="currentColor"
                class="bi bi-geo-alt"
                viewBox="0 0 16 16"
              >
                <path
                  d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"
                />
                <path
                  d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"
                />
              </svg>
              <p class="adres">302 Ridgeland Avenue 52246 Iowa City United States</p>
            </div>
          </div>
          
        </div>
      </div>
      <div class="container-fluid pr">
        <div class="container privacy-foot">
          <a href="privacyPolicy.html">Privacy policy</a>
          <a href="terms-of-service.html">Terms & Conditions</a>
          <a href="disclaimer.html">Disclaimer</a>
                
        </div>
      </div>
    </footer>


    <script>

          let menuToggleClickCount = 0;

          function toggleMenuVisibility() {
            menuToggleClickCount++;
            document.getElementById('dropdownMenu').style.display = (menuToggleClickCount % 2 === 0) ? 'none' : 'block';
          }

          window.addEventListener('resize', function () {
            document.getElementById('dropdownMenu').style.display = 'none';
            menuToggleClickCount = 0;
          });

          const headerTitleElement = document.querySelector('.header-title');
          if (window.getComputedStyle(headerTitleElement).alignItems === 'center') {
            headerTitleElement.style.textAlign = 'center';
          } else {
            headerTitleElement.style.textAlign = 'left';
          }

          document.querySelectorAll('.toggleIcon').forEach(iconElement => {
            iconElement.addEventListener('click', function () {
              const relatedContent = this.parentNode.nextElementSibling;
              relatedContent.style.display = relatedContent.style.display === 'block' ? 'none' : 'block';
              this.parentNode.classList.toggle('background-highlight');
              this.classList.toggle('background-none');
            });
          });

    </script>

     

</body>
</html>
