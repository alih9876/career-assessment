<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>

    <!-- <link href="./assets/css/style.css" rel="stylesheet" /> -->
    <style>
        * {
            box-sizing: border-box;
        }

        /* general styling */
        body {
            font-family: "Open Sans", sans-serif;
            counter-reset: page;
        }

        /* Create four equal columns that floats next to each other */
        .column {
            float: left;
            width: 25%;
            padding: 10px;
            border-right: 1px dotted #000;
            height: 100%; /* Should be removed. Only for demonstration */
        }

        /* Clear floats after the columns */
        .row:after {
            content: "";
            display: table;
            clear: both;

        }

        .row2 {
            margin: 15px
        }

        .row {
            display: inline
        }

        .bold {
            font-weight: bold;
        }

        .mb--15 {
            margin-bottom: -15px;
        }

        .d-inline-block {
            display: inline-block;
        }

        .align-right {
            text-align: right;
        }

        .align-center {
            text-align: center;
            margin: 0 auto;
        }

        .space-between {
            text-align: justify;
        }

        .space-between::after {
            content: "";
            width: 100%;
            display: inline-block;
        }

        .float-right {
            float: right;
        }

        .float-left {
            float: left;
        }

        .circle-logo {
            width: 60px;
        }

        .logo {
            width: 220px;
        }

        .title {
            margin-top: 5px;
        }

        .student-name {
            margin-bottom: 10px;
        }

        .bar-code {
            width: 200px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .align-center {
            align-self: center;
        }

        /*table*/
        table {
            margin-top: 10px;
            /*border: 1px solid #ccc;*/
            border-collapse: collapse;
            margin: 0;
            padding: 0;
            width: 100%;
            table-layout: fixed;
        }

        table tr {
            background-color: #fff;
            /*border: 1px solid #000;*/
            /*padding: .35em;*/
        }


        table th,
        table td {
            /*padding: .625em;*/
            /*border: 1px solid #000;*/
        }

        /*table end*/
        hr {
            border-top: 1px solid #000;
        }

        ul {
            list-style-type: decimal;
        }

        header {
            height: 74pt;
            top: 0;
            font-size: 12pt;
            width: 100%;
            display: flex;
            justify-content: end;
            align-items: center;
            padding: 4pt;
            filter: drop-shadow(0px 2px 2px rgba(0, 0, 0, 0.1));
        }

        .header-space {
            height: 74pt;
            top: 0;
            font-size: 12pt;
            display: flex;
            justify-content: center;
            position: relative;
        }

        .small_text {
            font-size: 16px;
        }

        .header-img{
            width: 18vw;
            height: 50pt;
        }

        footer {
            height: 26pt;
            display: flex;
            justify-content: center;
            bottom: 0;
            font-size: 14pt;
            position: fixed;
            background: #35b4ad;
            width: 100%;
            color: white;
            padding-top: 4pt;
        }

        .footer-space {
            height: 60pt;
            bottom: 0;
            font-size: 12pt;
            display: flex;
            justify-content: center;
            position: relative;
        }

        .blue-div {
            position: fixed;
            height: 50pt;
            width: 300pt;
            background: #88cffc;
            transform: skew(-23deg);
            right: 60pt;
            top: 0;
        }

        .dark-div {
            position: fixed;
            height: 24pt;
            width: 100pt;
            background: #5b95b9;
            transform: skew(25deg);
            right: 277pt;
            top: 26pt;
        }

        .line-div {
            position: fixed;
            width: 36%;
            color: white;
            padding-top: 5.4pt;
            padding-left: 8pt;
            text-align: start;
            background: #35b4ad;
            top: 32pt;
            height: 14pt;
            left: 0;
        }

        .white-div {
            position: absolute;
            height: 15pt;
            width: 16pt;
            background: white;
            right: -7pt;
            top: -0.4pt;
            transform: skew(25deg);
        }

        .header-text {
            position: fixed;
            height: 50pt;
            width: 300pt;
            right: 60pt;
            top: 15pt;
            color: white;
            font-size: 14pt;
            text-shadow: 2px 2px 2px rgba(0, 0, 0, 0.29);
        }

        .main-img {
            width: 100vw;
            height: 100vh;
            margin: -90pt 0 -10pt -5pt;
            position: relative;
            z-index: 999999;
        }

        .report-img {
            width: 46vw;
            object-fit: contain;
            margin-top: -20pt;
        }

        .container2 {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            width: 96%;
            margin: 10pt auto;
            word-break: break-all;
            
        }

        .string {
            border: 1px solid #ccc;
            padding: 10px; /* Add padding back if needed */
            margin: 0; /* Remove margin */
            white-space: nowrap; /* Prevent wrapping */
            font-size: 21px
        }

        .iconimg {
            display: block;
            margin: auto; /* Center the image horizontally */
            margin-bottom: 5px; /* Add space between image and text */
            width: 50px; /* Set image width */
            height: 50px; /* Set image height */
        }

        @media (min-width: 300px) and (max-width: 530px){
            h1 {
                font-size: 20pt !important;
            }

            h2 {
                font-size: 14pt !important;
            }

            li,strong,p, div  {
                font-size: 12pt !important;
            }

            .container2 {
                flex-direction: column;
            }

            .string {
                width: 100% !important;
            }

            .string span{
                font-size: 10pt !important;
            }

            svg.highcharts-root {
                width: 94vw !important;
            }

            header {
                background: white !important;
                z-index: 9999 !important;
                height: 36pt;
            }

            .header-img {
                width: 18vw !important;
                height: 30pt !important;
            }
        }

        @media (min-width: 531px) and (max-width: 767px){
            header {
                background: white !important;
                height: 50pt;
                z-index: 9999 !important;
            }

            .header-img {
                width: 18vw !important;
                height: 40pt !important;
            }
        }

        @media (min-width: 768px) and (max-width: 992px){
            header {
                background: white !important;
                height: 60pt;
                z-index: 9999 !important;
            }

            .header-img {
                width: 18vw !important;
                height: 50pt !important;
            }
        }

        @media (min-width: 993px) and (max-width: 1199px){
            header {
                background: white !important;
                height: 70pt;
                z-index: 9999 !important;
            }

            .header-img {
                width: 18vw !important;
                height: 60pt !important;
            }
        }

        @media print {
            header {
                background: transparent !important;
                height: 74pt;
                top: 0;
                font-size: 12pt;
                position: fixed;
                width: 100%;
                display: flex;
                justify-content: end;
                align-items: center;
                filter: drop-shadow(0px 2px 2px rgba(0, 0, 0, 0.1));
            }

            .string span{
                font-size: 12pt !important;
            }

            .header-space {
                height: 74pt;
                top: 0;
                font-size: 12pt;
                display: flex;
                justify-content: center;
                position: relative;
            }

            .small_text {
                font-size: 16px;
            }

            /* .header-img{
                width: 100vw;
                height: 70pt;
            } */

            .header-img{
                width: 12vw !important;
                height: 50pt;
            }

            footer {
                height: 26pt;
                display: flex;
                justify-content: center;
                bottom: 0;
                font-size: 14pt;
                position: fixed;
                background: #35b4ad;
                width: 100%;
                color: white;
                padding-top: 4pt;
            }

            .footer-space {
                height: 60pt;
                bottom: 0;
                font-size: 12pt;
                display: flex;
                justify-content: center;
                position: relative;
            }

            .blue-div {
                position: fixed;
                height: 50pt;
                width: 300pt;
                background: #88cffc;
                transform: skew(-23deg);
                right: 60pt;
                top: 0;
            }

            .dark-div {
                position: fixed;
                height: 24pt;
                width: 100pt;
                background: #5b95b9;
                transform: skew(25deg);
                right: 277pt;
                top: 26pt;
            }

            .line-div {
                position: fixed;
                width: 36%;
                color: white;
                padding-top: 5.4pt;
                padding-left: 8pt;
                text-align: start;
                background: #35b4ad;
                top: 32pt;
                height: 14pt;
                left: 0;
            }

            .white-div {
                position: absolute;
                height: 15pt;
                width: 16pt;
                background: white;
                right: -7pt;
                top: -0.4pt;
                transform: skew(25deg);
            }

            .header-text {
                position: fixed;
                height: 50pt;
                width: 300pt;
                right: 60pt;
                top: 15pt;
                color: white;
                font-size: 14pt;
                text-shadow: 2px 2px 2px rgba(0, 0, 0, 0.29);
            }

            .main-img {
                width: 100vw;
                height: 100vh;
                margin: -90pt 0 -10pt -5pt;
                position: relative;
                z-index: 999999;
            }

            .report-img {
                width: 46vw;
                object-fit: contain;
                margin-top: -20pt;
            }

            .container2 {
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-start;
                width: 96%;
                margin: 10pt auto;
                word-break: break-all;
                
            }

            .string {
                border: 1px solid #ccc;
                padding: 10px; /* Add padding back if needed */
                margin: 0; /* Remove margin */
                white-space: nowrap; /* Prevent wrapping */
                font-size: 21px
            }

            .iconimg {
                display: block;
                margin: auto; /* Center the image horizontally */
                margin-bottom: 5px; /* Add space between image and text */
                width: 50px; /* Set image width */
                height: 50px; /* Set image height */
            }

            @page {
                margin: 0 0 20pt 0 !important;
                padding: 0 0 20pt 0 !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;   /* Chrome, Safari 6 – 15.3, Edge */
                color-adjust: exact !important;                 /* Firefox 48 – 96 */
                print-color-adjust: exact !important;           /* Firefox 97+, Safari 15.4+ */
            }

        }

    </style>

</head>
<body>
<table>
    <thead>
        <tr>
            <th>
                <div class="header-space">
                    <header>
                        <!-- <img style="page-break-after: always;" class="header-img" src="{{ asset('images/header.png') }}" alt="Image" > -->
                        <img style="page-break-after: always;" class="header-img" src="{{ asset('images/IAED-01.png') }}" alt="Image" >
                    </header>
                </div>
            </th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>
                <img style="page-break-after: always;" class="main-img" src="{{ asset('images/first.png') }}" alt="Image" height="600px" width="600px">
                <div style="padding-top:20pt;" align="center">
                    <h2 class="small_text">Report Prepared For <br>
                        <span style="color:orange"><?php echo $data['userName']; ?></span><br>
                        <?php echo $data['reportDate']; ?><br>
                        By <br>
                        <span style="color:green">Educational Services Pakistan</span>
                    </h2>
                    <br>
                    <img class="report-img" src="{{ asset('images/second.png') }}" alt="Image">
                </div>

                <div style="padding-top:30pt;" align="left">
                    <h2 style="color:#35b4ad; padding: 0 20pt;">INTRODUCTION</h2>
                    <p style="font-size: 16px; text-align: justify; padding: 0 20pt;">
                        <?php echo nl2br(settings('test_report_introduction')); ?>
                    </p>
                </div>

                {{-- <div align="left">
                    <h2 style="color:#35b4ad; padding: 0 20pt;">INTRODUCTION TO EDUCATIONAL SERVICES PAKISTAN (ESP)</h2>
                    <p style="font-size: 16px; text-align: justify; padding: 0 20pt;">Educational Services Pakistan (ESP) is working to set
                        new educational standards by utilizing the invaluable experience of seasoned educationaists in the
                        fields of school development, curriculum, character building, project based learning, creative
                        writings and training. ESP provide consultancy in the light of latest educational and management
                        research and helps schools develop modern management systems.</p>
                    <p style="font-size: 16px; text-align: justify; padding: 0 20pt;"> We are a community of innovative professionals
                        dedicated to improving education. We exist to improve learner’s achievement and institutional
                        performance. Our programs and services will meet both needs and enable all to succeed. We are
                        committed to reach, inspire, support and educate learners, educators and educational leadership
                        through our services and innovative technology. We seek to understand the context and practices of
                        institutions, educators, learners and communities through evidence-based processes. We serve our
                        partners best by collaborating and learning with them. We identify effective practices across and
                        interpret and apply them in holistic education landscape.
                    </p>
                    <p style="font-size: 16px; text-align: justify; padding: 0 20pt;"> Our success depends upon high-performing people,
                        working together towards achieving organizational goals. We value teamwork, integrity, effort and
                        commitment. We expect superior performance and accept responsibility for our actions and results.
                        Each of us will carry out our duties in a manner that enables all of us to succeed. To work with the
                        high-esteemed hallmark of honesty, courage, fair play and initiative-taking along with the teamwork
                        of our people and our ability to respond effectively to the positive and productive changes taking
                        place in all aspects of life including communication, skills, technology and environment. We believe
                        accountability for results is an essential component of every successful organization.
                    </p>
                </div> --}}

                {{-- <div style="page-break-after: always;" align="left">
                    <h2 style="color:#35b4ad; padding: 0 20pt;">ESP CAREER EXPLORATION SERVICE</h2>
                    <p style="font-size: 16px; text-align: justify; padding: 0 20pt;">ESP - ECC (Explore Career Compatibility) service is
                        committed in holistic development of learners exclusively in personality, intelligence, emotional
                        intelligence, and career development. Educational and professional development is the sole purpose
                        of this service. After standardized psychometric assessment of learners, we are providing result
                        oriented management plan to build up a sound and good Muslim professional across Pakistan. Dignity,
                        quality services and confidentiality are hallmark of ESP - ECC service. ESP - ECC service deliver
                        training workshops, advocacy seminars, and awareness sessions to its various stakeholders
                        exclusively for learners, educationists and parents.</p><br>
                </div> --}}

                {{--            <div align="center">--}}
                {{--                <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="130px" width="700px">--}}
                {{--            </div>--}}

                <div align="center">
                    <h1 style="color:#35b4ad">Content</h1>
                </div>

                <?php if ($data['isPersonality'] && !$data['isPersonalityUnFinished']) { ?>
                    <div align="left">
                        <h2 style="color:#35b4ad; padding: 0 20pt;">Personality Type Report</h2>
                        <ol style="font-size: 14.6pt; padding: 0 40pt;">
                            <li>Professions of Interest w.r.t. Your Personality</li>
                            <li>Your Personality Strengths</li>
                            <li>Your Personality Improvement Areas</li>
                            <li>Management Plan for Personality</li>
                        </ol>
                    </div>
                <?php } ?>

                <?php if ($data['isEmotional'] && !$data['isEmotionalUnFinished']) { ?>
                    <div align="left">
                        <h2 style="color:#35b4ad; padding: 0 20pt;">Emotional Intelligence Report</h2>
                        <ul style="font-size: 14.6pt; padding: 0 40pt;">
                            <li>Definition of Emotional Intelligence
                            <li>Self-Awareness</li>
                            <li>Self-Confidence</li>
                            <li>Self-Control</li>
                            <li>Empathy</li>
                            <li>Motivation</li>
                            <li>Social Competency</li>
                            <li>Management Plan for Emotional Intelligence</li>
                            </li>
                        </ul>
                    </div>
                <?php } ?>

                <div align="left">
                    <h2 style="color:#35b4ad; padding: 0 20pt;">Intelligence Quotient Report</h2>
                    <ul style="font-size: 14.6pt; padding: 0 40pt;">
                        <li>Definition of Intelligence
                        <?php if ($data['isNumerical'] && !$data['isNumericalUnFinished']) { ?>
                        <li>Numerical Reasoning Ability</li>
                        <li>Management Plan for Numerical Reasoning Ability</li>
                        <?php        } ?>
                        <?php if ($data['isFigure'] && !$data['isFigureUnFinished']) { ?>
                        <li>Figurative Work Ability</li>
                        <li>Management Plan for Figurative Work Ability</li>
                        <?php        } ?>
                        <?php if ($data['isVisual'] && !$data['isVisualUnFinished']) { ?>
                        <li>Visual Reasoning Ability</li>
                        <li>Management Plan for Visual Reasoning Ability</li>
                        <?php        } ?>
                        <?php if ($data['isSpatial'] && !$data['isSpatialUnFinished']) { ?>
                        <li>Spatial Recognition Ability</li>
                        <li>Management Plan for Spatial Recognition Ability</li>
                        <?php        } ?>
                        <?php if ($data['isThree'] && !$data['isThreeUnFinished']) { ?>
                        <li>Three Dimensional (3-D) Ability</li>
                        <li>Management Plan for Three Dimensional/Dimensions (3-D) Ability</li>
                        <?php        } ?>
                        </li>
                    </ul>
                </div>

                <?php if ($data['isCarrier']) { ?>
                    {{-- <div align="left">
                        <h4><u><i>Carrier Interest Report</u></i></h4>
                            <ul>
                                <li>Definition of Career Development
                                    <ol>
                                        <li>Top Professions of Your Interest w.r.t Intelligence Quotient</li>
                                        <li>Management Plan for Career Development</li>
                                    </ol>
                                </li>
                            </ul>
                    </div> --}}
                <?php } ?>

                {{-- <div align="center">--}}
                {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                {{-- </div>--}}

                <?php
                ?>

                <div align="center" style="page-break-before: always;">
                    <h1 style="color:#35b4ad">Executive Summary</h1>
                </div>

                <?php if ($data['isPersonality'] && !$data['isPersonalityUnFinished']) { ?>
                    <div align="center">
                        <h1 style="color:#35b4ad; padding-top: 10pt">Professions According To Personality</h1><br>
                        <?php if (!empty($data['personalityTestProfessions'])) { ?>
                            <div class="container2">
                                    <?php        
                                    foreach ($data['personalityTestProfessions'] as $key => $value) {
                                        if ($key > 2) {
                                            break;
                                            }
                                    ?>
                                    <div class="string" style="width: 50%">
                                        <img class="iconimg" src="{{asset(settings($value))}}" alt="{{settings($value)}}">
                                        <span style="word-break: break-all;font-size: 14pt;"><?php echo $value; ?></span>
                                    </div>
                                    <?php }?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
                    
                <input type="hidden" name="isEmotional" id="isEmotional" value={{$data['isEmotional']}}>
                <?php 
                    if ($data['isEmotional']) {
                    if ($data['isEmotional'] && !$data['isEmotionalUnFinished']) { ?>
                    <div align="left">
                        <h2 style="color:#35b4ad; padding: 0 20pt;">Emotional Quotient - EQ</h2><br>
                    </div>
                    <div style="margin-left:1px;page-break-after: always;" align="center" id="container1"></div>
                <?php } }  ?>

                <?php if ($data['isNumerical'] || $data['isFigure'] || $data['isVisual'] || $data['isSpatial'] || $data['isThree']) { ?>
                    <div align="left">
                        <h2 style="color:#35b4ad; padding: 0 20pt;">Intelligence Quotient - IQ</h2><br>
                    </div>
                    <div style="margin-left:1px" align="center" id="container2"></div>
                <?php } ?>

                <?php if ($data['isCarrier']) { ?>
                    {{-- <div align="center">
                        <h2>Professions According To Career Development and Interest</h2><br>
                    </div>
                    <hr> --}}
                <?php } ?>

                {{-- <div align="center">--}}
                {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                {{-- </div>--}}

                <?php if ($data['isPersonality'] && !$data['isPersonalityUnFinished']) { ?>
                    <div style="page-break-before: always" align="center">
                        <h1 style="color:#35b4ad">1. Personality Analysis</h1>
                        <h2 align="left" style="color:#35b4ad; padding: 0 20pt">Personality Type Report</h2>
                        <div align="left" style="font-size: 14.6pt; line-height: 18pt; text-align: justify; padding: 0 20pt;">
                            <?php echo nl2br($data['personalityTestContent']); ?>
                        </div>
                    </div>

                    {{-- <div align="center">--}}
                    {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                    {{-- </div>--}}
                <?php } ?>

                <?php if ($data['isEmotional'] && !$data['isEmotionalUnFinished']) { ?>
                    <div style="page-break-before: always" align="center">
                        <h1 style="color:#35b4ad">2. Emotional Analysis</h1>
                    </div>
                    <div style="margin-left:1px" align="center" id="container3"></div>
                    <h2 align="left" style="color:#35b4ad; padding: 0 20pt;">Management Plan for Emotional Intelligence</h2>
                    <div align="left" style="font-size: 14.6pt; line-height: 18pt; text-align: justify; padding: 0 20pt;">
                        <?php if (!empty($data['emotionalTestContent'])) {
                            foreach ($data['emotionalTestContent'] as $key => $value) {  ?>
                                <?php echo $key + 1 . '. ' . nl2br($value) ?>
                        <?php } } ?>
                    </div>
                    {{-- <div align="center">--}}
                    {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                    {{-- </div>--}}
                <?php } ?>

                <?php if ($data['isNumerical'] && !$data['isNumericalUnFinished']) { ?>
                    <div style="page-break-before: always" align="center">
                        <h1 style="color:#35b4ad">3. Numerical Rationality Test</h1>
                    </div>
                    <div style="margin-left:1px" align="center" id="container4"></div>
                    <h2 align="left" style="color:#35b4ad; padding: 0 20pt;">Management Plan for Numerical Reasoning Ability</h2>
                    <div align="left" style="font-size: 14.6pt; line-height: 18pt; text-align: justify; padding: 0 20pt;">
                        <?php if (!empty($data['numericalTestContent'])) {
                            foreach ($data['numericalTestContent'] as $key => $value) {  ?>
                            <?php echo $key + 1 . '. ' . nl2br($value) ?>
                        <?php } } ?>
                    </div>
                    {{-- <div align="center">--}}
                    {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                    {{-- </div>--}}
                <?php } ?>

                <?php if ($data['isFigure'] && !$data['isFigureUnFinished']) { ?>
                    <div style="page-break-before: always" align="center">
                        <h1 style="color:#35b4ad">4. Figurative Rationality Test</h1>
                    </div>
                    <div style="margin-left:1px" align="center" id="container5"></div>
                    <h2 align="left" style="color:#35b4ad; padding: 0 20pt;">Management Plan for Figure Work Ability</h2>
                    <div align="left" style="font-size: 14.6pt; line-height: 18pt; text-align: justify; padding: 0 20pt;">
                        <?php if (!empty($data['figureTestContent'])) {
                            foreach ($data['figureTestContent'] as $key => $value) {  ?>
                                <?php echo $key + 1 . '. ' . nl2br($value) ?>
                        <?php } } ?>
                    </div>
                    {{-- <div align="center">--}}
                    {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                    {{-- </div>--}}
                <?php } ?>

                <?php if ($data['isVisual'] && !$data['isVisualUnFinished']) { ?>
                    <div style="page-break-before: always" align="center">
                        <h1 style="color:#35b4ad">5. Visual Rationality Test</h1>
                    </div>
                    <div style="margin-left:1px" align="center" id="container6"></div>
                    <h2 align="left" style="color:#35b4ad; padding: 0 20pt;">Management Plan for Visual Reasoning Ability</h2>
                    <div align="left" style="font-size: 14.6pt; line-height: 18pt; text-align: justify; padding: 0 20pt;">
                        <?php if (!empty($data['visualTestContent'])) {
                            foreach ($data['visualTestContent'] as $key => $value) {  ?>
                            <?php echo $key + 1 . '. ' . nl2br($value) ?>
                        <?php } } ?>
                    </div>
                <?php } ?>

                <?php if ($data['isSpatial'] && !$data['isSpatialUnFinished']) { ?>
                    <div style="page-break-before: always" align="center">
                        <h1 style="color:#35b4ad">6. Spatial Rationality Test</h1>
                    </div>
                    <div style="margin-left:1px" align="center" id="container7"></div>
                    <h2 align="left" style="color:#35b4ad; padding: 0 20pt;">Management Plan for Spatial Recognition Ability</h2>
                    <div align="left" style="font-size: 14.6pt; line-height: 18pt; text-align: justify; padding: 0 20pt;">
                            <?php if (!empty($data['spatialTestContent'])) {
                                foreach ($data['spatialTestContent'] as $key => $value) {  ?>
                                <?php echo $key . '. ' . nl2br($value); ?>
                            <?php } } ?>
                    </div>
                    {{-- <div align="center">--}}
                    {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                    {{-- </div>--}}
                <?php } ?>

                <?php if ($data['isThree'] && !$data['isThreeUnFinished']) { ?>
                    <div style="page-break-before: always" align="center">
                        <h1 style="color:#35b4ad">7. 3-D Rationality Test</h1>
                    </div>
                    <div style="margin-left:1px" align="center" id="container8"></div>
                    <h2 align="left" style="color:#35b4ad; padding: 0 20pt;"><?php    echo "Management Plan for Three Dimensional/Dimensions (3-D) Ability" ?></h2>
                    <div align="left" style="font-size: 14.6pt; line-height: 18pt; text-align: justify; padding: 0 20pt;">
                        <h4>Definition of Pareidolia</h4>
                            <?php echo nl2br($data['threeTestContent']) ?>
                    </div>
                    {{-- <div align="center">--}}
                    {{-- <img src="{{ asset('assets/report_3.jpg') }}" alt="Image" height="80px" width="700px">--}}
                    {{-- </div>--}}
                <?php } ?>
            </td>
        </tr>
    </tbody>

    {{--    <tfoot>--}}
    {{--    <tr>--}}
    {{--        <td>--}}
    {{--            <div class="footer-space">--}}
    {{--                <footer>Educational Services Pakistan</footer>--}}
    {{--            </div>--}}
    {{--        </td>--}}
    {{--    </tr>--}}
    {{--    </tfoot>--}}
</table>
</body>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/offline-exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>
    Highcharts.chart('container1', {
        chart: {
            type: 'column',
            height: 360,
            width: 500,
            align: 'right'
        },
        title: {
            text: null,
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArray'][0]}}', '{{$data['colorArray'][1]}}', '{{$data['colorArray'][2]}}', '{{$data['colorArray'][3]}}', '{{$data['colorArray'][4]}}', '{{$data['colorArray'][5]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['Self Awareness({{$data['percentageLevelArray'][0]}})', {{$data['percentageArray'][0]}}],
                ['Self Confidence({{$data['percentageLevelArray'][1]}})', {{$data['percentageArray'][1]}}],
                ['Self Control({{$data['percentageLevelArray'][2]}})', {{$data['percentageArray'][2]}}],
                ['Empathy({{$data['percentageLevelArray'][3]}})', {{$data['percentageArray'][3]}}],
                ['Motivation({{$data['percentageLevelArray'][4]}})', {{$data['percentageArray'][4]}}],
                ['Social Competence({{$data['percentageLevelArray'][5]}})', {{$data['percentageArray'][5]}}],

            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });

    Highcharts.chart('container2', {
        chart: {
            type: 'column',
            height: 360,
            width: 490,
            align: 'right'
        },
        title: {
            text: null,
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArray2'][0]}}', '{{$data['colorArray2'][1]}}', '{{$data['colorArray2'][2]}}', '{{$data['colorArray2'][3]}}', '{{$data['colorArray2'][4]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['Numerical Rationality Test({{$data['percentageLevelArray2'][0]}})', {{$data['percentageArray2'][0]}}],
                ['Visual Rationality Test({{$data['percentageLevelArray2'][1]}})', {{$data['percentageArray2'][1]}}],
                ['Spatial Rationality Test({{$data['percentageLevelArray2'][2]}})', {{$data['percentageArray2'][2]}}],
                ['3-D Rationality Test({{$data['percentageLevelArray2'][3]}})', {{$data['percentageArray2'][3]}}],
                ['Figurative Rationality Test({{$data['percentageLevelArray2'][4]}})', {{$data['percentageArray2'][4]}}],

            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });

    Highcharts.chart('container3', {
        chart: {
            type: 'column',
            height: 400,
            width: 500,
            align: 'right'
        },
        title: {
            text: null
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArray'][0]}}', '{{$data['colorArray'][1]}}', '{{$data['colorArray'][2]}}', '{{$data['colorArray'][3]}}', '{{$data['colorArray'][4]}}', '{{$data['colorArray'][5]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['Self Awareness({{$data['percentageLevelArray'][0]}})', {{$data['percentageArray'][0]}}],
                ['Self Confidence({{$data['percentageLevelArray'][1]}})', {{$data['percentageArray'][1]}}],
                ['Self Control({{$data['percentageLevelArray'][2]}})', {{$data['percentageArray'][2]}}],
                ['Empathy({{$data['percentageLevelArray'][3]}})', {{$data['percentageArray'][3]}}],
                ['Motivation({{$data['percentageLevelArray'][4]}})', {{$data['percentageArray'][4]}}],
                ['Social Competence({{$data['percentageLevelArray'][5]}})', {{$data['percentageArray'][5]}}],

            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });

//     Highcharts.chart('container44', {
//     chart: {
//         type: 'bar',
//         // height: 400,
//         // width: 170,
//         align: 'left'
//     },
//     title: {
//         text: "Numerical Rationality Test",
//         align: 'right'
//     },
//     exporting: {
//             enabled: false
//         },
//         credits: {
//             enabled: false
//         },
//     subtitle: {
//         text: null,
//         align: 'left'
//     },
//     xAxis: {
//         categories: ['Africa'],
//         title: {
//             text: null
//         },
//         gridLineWidth: 1,
//         lineWidth: 0
//     },
//     yAxis: {
//         min: 0,
//         title: {
//             text: 'Population (millions)',
//             align: 'high'
//         },
//         labels: {
//             overflow: 'justify'
//         },
//         gridLineWidth: 0
//     },
//     tooltip: {
//         valueSuffix: ' millions'
//     },
//     plotOptions: {
//         bar: {
//             borderRadius: '50%',
//             dataLabels: {
//                 enabled: true
//             },
//             groupPadding: 0.1
//         }
//     },
//     legend: {
//         layout: 'vertical',
//         align: 'right',
//         verticalAlign: 'top',
//         x: -40,
//         y: 80,
//         floating: true,
//         borderWidth: 1,
//         backgroundColor:
//             Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
//         shadow: true
//     },
//     credits: {
//         enabled: false
//     },
//     series: [{
//         name: 'Year 1990',
//         data: [631, 727, 3202, 721]
//     }, {
//         name: 'Year 2000',
//         data: [814, 841, 3714, 726]
//     }, {
//         name: 'Year 2018',
//         data: [1276, 1007, 4561, 746]
//     }]
// });

    Highcharts.chart('container4', {
        chart: {
            type: 'column',
            height: 400,
            width: 170,
            align: 'right'
        },
        title: {
            text: null
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArrayNumerical'][0]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['Numerical Rationality Test({{$data['percentageLevelArrayNumerical'][0]}})', {{$data['percentageArrayNumerical'][0]}}],
            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });

    Highcharts.chart('container5', {
        chart: {
            type: 'column',
            height: 400,
            width: 170,
            align: 'right'
        },
        title: {
            text: null
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArrayFigure'][0]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['Figurative Rationality Test({{$data['percentageLevelArrayFigure'][0]}})', {{$data['percentageArrayFigure'][0]}}],
            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });

    Highcharts.chart('container6', {
        chart: {
            type: 'column',
            height: 400,
            width: 170,
            align: 'right'
        },
        title: {
            text: null
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArrayVisual'][0]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['Visual Rationality Test({{$data['percentageLevelArrayVisual'][0]}})', {{$data['percentageArrayVisual'][0]}}],
            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });

    Highcharts.chart('container7', {
        chart: {
            type: 'column',
            height: 400,
            width: 170,
            align: 'right'
        },
        title: {
            text: null
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArraySpatial'][0]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['Spatial Rationality Test({{$data['percentageLevelArraySpatial'][0]}})', {{$data['percentageArraySpatial'][0]}}],
            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });

    Highcharts.chart('container8', {
        chart: {
            type: 'column',
            height: 400,
            width: 170,
            align: 'right'
        },
        title: {
            text: null
        },
        exporting: {
            enabled: false
        },
        credits: {
            enabled: false
        },
        xAxis: {
            type: 'category',
            labels: {
                autoRotation: [-45, -90],
                style: {
                    fontSize: '10px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        },
        yAxis: {
            min: 0,
            max: 100,
            title: {
                text: 'Percentage'
            }
        },
        legend: {
            enabled: false
        },
        tooltip: {
            pointFormat: '<b>{point.y:.1f} percent</b>'
        },
        series: [{
            name: 'Percent',
            colors: [
                '{{$data['colorArrayThree'][0]}}',
            ],
            colorByPoint: true,
            groupPadding: 0,
            data: [
                ['3-D Rationality Test({{$data['percentageLevelArrayThree'][0]}})', {{$data['percentageArrayThree'][0]}}],
            ],
            dataLabels: {
                enabled: true,
                rotation: 0,
                color: '#FFFFFF',
                inside: true,
                verticalAlign: 'top',

                format: '{point.y:.1f}', // one decimal
                y: 10, // 10 pixels down from the top
                style: {
                    fontSize: '13px',
                    fontFamily: 'Verdana, sans-serif'
                }
            }
        }]
    });
</script>
</html>
