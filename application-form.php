<?php
$currentURL = $_SERVER['REQUEST_URI'];
// Check if the URL ends with a slash
if (substr($currentURL, -1) === '/') {
  // Remove the trailing slash
  $currentURL = rtrim($currentURL, '/');
  header("location: $currentURL");
}

include("class2.php");
ob_start();
?>
<!DOCTYPE html>
<html>

<head>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial- scale=1.0">
  <link rel="stylesheet" type="text/css" href="css.css">
  <title><?= $auth->Web('name') ?> | School Solution Systems Login Page</title>
  <link href="<?= $auth->Web('logo') ?>" rel="icon">
  <link href="<?= $auth->Web('logo') ?>" rel="apple-touch-icon">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
  <style type="text/css">
    body {
      background-image: url("img/bg.jpg");
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-size: cover;
    }

    .panel-body a {
      color: #666;
      font-style: 12px;
      text-align: center;
    }

    #text_1 {
      text-align: center;
      color: #666;
    }

    .mt-4 {
      margin-top: 10px;
    }

    .req {
      color: red
    }

    .loading {
      display: none;
    }

    /* .search_select {
      width: 100%;
    } */
  </style>
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-lg-12" id="panel_1">
        <div class="panel panel-info" id="panel_1">
          <div class="panel-heading" id="p_heading">
            <p class="text-center"><img src="<?= $auth->Web('logo') ?>" class="img-responsive logo"></p>
            <h4 class="text-center"><?= $auth->Web('name') ?></h4>
          </div>
          <div class="panel-body">
            <h1 class="text-center">APPLICATION FORM</h1>
            <br>






            <form id="personal_data" class="forms personal" method="POST">
              <h3 class="text-center">Personal Information</h3>
              <div class="row">
                <input type="hidden" name="title" value="Personal Information">
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>First Name <c class="req">*</c></label>
                  <input type="" id="fname" name="first_name" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Last Name (Surname) <c class="req">*</c></label>
                  <input type="" id="lname" name="last_name" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Address line 1 <c class="req">*</c></label>
                  <input type="" name="address1" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Address line 2</label>
                  <input type="" name="address2" class="form-control">
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Country <c class="req">*</c></label>
                  <select id="student_country" class="form-control" name="country" required>
                    <option value="">Select Country</option>
                    <option value="Afganistan">Afghanistan</option>
                    <option value="Albania">Albania</option>
                    <option value="Algeria">Algeria</option>
                    <option value="American Samoa">American Samoa</option>
                    <option value="Andorra">Andorra</option>
                    <option value="Angola">Angola</option>
                    <option value="Anguilla">Anguilla</option>
                    <option value="Antigua &amp; Barbuda">Antigua &amp; Barbuda</option>
                    <option value="Argentina">Argentina</option>
                    <option value="Armenia">Armenia</option>
                    <option value="Aruba">Aruba</option>
                    <option value="Australia">Australia</option>
                    <option value="Austria">Austria</option>
                    <option value="Azerbaijan">Azerbaijan</option>
                    <option value="Bahamas">Bahamas</option>
                    <option value="Bahrain">Bahrain</option>
                    <option value="Bangladesh">Bangladesh</option>
                    <option value="Barbados">Barbados</option>
                    <option value="Belarus">Belarus</option>
                    <option value="Belgium">Belgium</option>
                    <option value="Belize">Belize</option>
                    <option value="Benin">Benin</option>
                    <option value="Bermuda">Bermuda</option>
                    <option value="Bhutan">Bhutan</option>
                    <option value="Bolivia">Bolivia</option>
                    <option value="Bonaire">Bonaire</option>
                    <option value="Bosnia &amp; Herzegovina">Bosnia &amp; Herzegovina</option>
                    <option value="Botswana">Botswana</option>
                    <option value="Brazil">Brazil</option>
                    <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
                    <option value="Brunei">Brunei</option>
                    <option value="Bulgaria">Bulgaria</option>
                    <option value="Burkina Faso">Burkina Faso</option>
                    <option value="Burundi">Burundi</option>
                    <option value="Cambodia">Cambodia</option>
                    <option value="Cameroon">Cameroon</option>
                    <option value="Canada">Canada</option>
                    <option value="Canary Islands">Canary Islands</option>
                    <option value="Cape Verde">Cape Verde</option>
                    <option value="Cayman Islands">Cayman Islands</option>
                    <option value="Central African Republic">Central African Republic</option>
                    <option value="Chad">Chad</option>
                    <option value="Channel Islands">Channel Islands</option>
                    <option value="Chile">Chile</option>
                    <option value="China">China</option>
                    <option value="Christmas Island">Christmas Island</option>
                    <option value="Cocos Island">Cocos Island</option>
                    <option value="Colombia">Colombia</option>
                    <option value="Comoros">Comoros</option>
                    <option value="Congo">Congo</option>
                    <option value="Cook Islands">Cook Islands</option>
                    <option value="Costa Rica">Costa Rica</option>
                    <option value="Cote DIvoire">Cote DIvoire</option>
                    <option value="Croatia">Croatia</option>
                    <option value="Cuba">Cuba</option>
                    <option value="Curaco">Curacao</option>
                    <option value="Cyprus">Cyprus</option>
                    <option value="Czech Republic">Czech Republic</option>
                    <option value="Denmark">Denmark</option>
                    <option value="Djibouti">Djibouti</option>
                    <option value="Dominica">Dominica</option>
                    <option value="Dominican Republic">Dominican Republic</option>
                    <option value="East Timor">East Timor</option>
                    <option value="Ecuador">Ecuador</option>
                    <option value="Egypt">Egypt</option>
                    <option value="El Salvador">El Salvador</option>
                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                    <option value="Eritrea">Eritrea</option>
                    <option value="Estonia">Estonia</option>
                    <option value="Ethiopia">Ethiopia</option>
                    <option value="Falkland Islands">Falkland Islands</option>
                    <option value="Faroe Islands">Faroe Islands</option>
                    <option value="Fiji">Fiji</option>
                    <option value="Finland">Finland</option>
                    <option value="France">France</option>
                    <option value="French Guiana">French Guiana</option>
                    <option value="French Polynesia">French Polynesia</option>
                    <option value="French Southern Ter">French Southern Ter</option>
                    <option value="Gabon">Gabon</option>
                    <option value="Gambia">Gambia</option>
                    <option value="Georgia">Georgia</option>
                    <option value="Germany">Germany</option>
                    <option value="Ghana">Ghana</option>
                    <option value="Gibraltar">Gibraltar</option>
                    <option value="Great Britain">Great Britain</option>
                    <option value="Greece">Greece</option>
                    <option value="Greenland">Greenland</option>
                    <option value="Grenada">Grenada</option>
                    <option value="Guadeloupe">Guadeloupe</option>
                    <option value="Guam">Guam</option>
                    <option value="Guatemala">Guatemala</option>
                    <option value="Guinea">Guinea</option>
                    <option value="Guyana">Guyana</option>
                    <option value="Haiti">Haiti</option>
                    <option value="Hawaii">Hawaii</option>
                    <option value="Honduras">Honduras</option>
                    <option value="Hong Kong">Hong Kong</option>
                    <option value="Hungary">Hungary</option>
                    <option value="Iceland">Iceland</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="India">India</option>
                    <option value="Iran">Iran</option>
                    <option value="Iraq">Iraq</option>
                    <option value="Ireland">Ireland</option>
                    <option value="Isle of Man">Isle of Man</option>
                    <option value="Israel">Israel</option>
                    <option value="Italy">Italy</option>
                    <option value="Jamaica">Jamaica</option>
                    <option value="Japan">Japan</option>
                    <option value="Jordan">Jordan</option>
                    <option value="Kazakhstan">Kazakhstan</option>
                    <option value="Kenya">Kenya</option>
                    <option value="Kiribati">Kiribati</option>
                    <option value="Korea North">Korea North</option>
                    <option value="Korea Sout">Korea South</option>
                    <option value="Kuwait">Kuwait</option>
                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                    <option value="Laos">Laos</option>
                    <option value="Latvia">Latvia</option>
                    <option value="Lebanon">Lebanon</option>
                    <option value="Lesotho">Lesotho</option>
                    <option value="Liberia">Liberia</option>
                    <option value="Libya">Libya</option>
                    <option value="Liechtenstein">Liechtenstein</option>
                    <option value="Lithuania">Lithuania</option>
                    <option value="Luxembourg">Luxembourg</option>
                    <option value="Macau">Macau</option>
                    <option value="Macedonia">Macedonia</option>
                    <option value="Madagascar">Madagascar</option>
                    <option value="Malaysia">Malaysia</option>
                    <option value="Malawi">Malawi</option>
                    <option value="Maldives">Maldives</option>
                    <option value="Mali">Mali</option>
                    <option value="Malta">Malta</option>
                    <option value="Marshall Islands">Marshall Islands</option>
                    <option value="Martinique">Martinique</option>
                    <option value="Mauritania">Mauritania</option>
                    <option value="Mauritius">Mauritius</option>
                    <option value="Mayotte">Mayotte</option>
                    <option value="Mexico">Mexico</option>
                    <option value="Midway Islands">Midway Islands</option>
                    <option value="Moldova">Moldova</option>
                    <option value="Monaco">Monaco</option>
                    <option value="Mongolia">Mongolia</option>
                    <option value="Montserrat">Montserrat</option>
                    <option value="Morocco">Morocco</option>
                    <option value="Mozambique">Mozambique</option>
                    <option value="Myanmar">Myanmar</option>
                    <option value="Nambia">Nambia</option>
                    <option value="Nauru">Nauru</option>
                    <option value="Nepal">Nepal</option>
                    <option value="Netherland Antilles">Netherland Antilles</option>
                    <option value="Netherlands">Netherlands (Holland, Europe)</option>
                    <option value="Nevis">Nevis</option>
                    <option value="New Caledonia">New Caledonia</option>
                    <option value="New Zealand">New Zealand</option>
                    <option value="Nicaragua">Nicaragua</option>
                    <option value="Niger">Niger</option>
                    <option selected value="Nigeria">Nigeria</option>
                    <option value="Niue">Niue</option>
                    <option value="Norfolk Island">Norfolk Island</option>
                    <option value="Norway">Norway</option>
                    <option value="Oman">Oman</option>
                    <option value="Pakistan">Pakistan</option>
                    <option value="Palau Island">Palau Island</option>
                    <option value="Palestine">Palestine</option>
                    <option value="Panama">Panama</option>
                    <option value="Papua New Guinea">Papua New Guinea</option>
                    <option value="Paraguay">Paraguay</option>
                    <option value="Peru">Peru</option>
                    <option value="Phillipines">Philippines</option>
                    <option value="Pitcairn Island">Pitcairn Island</option>
                    <option value="Poland">Poland</option>
                    <option value="Portugal">Portugal</option>
                    <option value="Puerto Rico">Puerto Rico</option>
                    <option value="Qatar">Qatar</option>
                    <option value="Republic of Montenegro">Republic of Montenegro</option>
                    <option value="Republic of Serbia">Republic of Serbia</option>
                    <option value="Reunion">Reunion</option>
                    <option value="Romania">Romania</option>
                    <option value="Russia">Russia</option>
                    <option value="Rwanda">Rwanda</option>
                    <option value="St Barthelemy">St Barthelemy</option>
                    <option value="St Eustatius">St Eustatius</option>
                    <option value="St Helena">St Helena</option>
                    <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                    <option value="St Lucia">St Lucia</option>
                    <option value="St Maarten">St Maarten</option>
                    <option value="St Pierre &amp; Miquelon">St Pierre &amp; Miquelon</option>
                    <option value="St Vincent &amp; Grenadines">St Vincent &amp; Grenadines</option>
                    <option value="Saipan">Saipan</option>
                    <option value="Samoa">Samoa</option>
                    <option value="Samoa American">Samoa American</option>
                    <option value="San Marino">San Marino</option>
                    <option value="Sao Tome &amp; Principe">Sao Tome &amp; Principe</option>
                    <option value="Saudi Arabia">Saudi Arabia</option>
                    <option value="Senegal">Senegal</option>
                    <option value="Seychelles">Seychelles</option>
                    <option value="Sierra Leone">Sierra Leone</option>
                    <option value="Singapore">Singapore</option>
                    <option value="Slovakia">Slovakia</option>
                    <option value="Slovenia">Slovenia</option>
                    <option value="Solomon Islands">Solomon Islands</option>
                    <option value="Somalia">Somalia</option>
                    <option value="South Africa">South Africa</option>
                    <option value="Spain">Spain</option>
                    <option value="Sri Lanka">Sri Lanka</option>
                    <option value="Sudan">Sudan</option>
                    <option value="Suriname">Suriname</option>
                    <option value="Swaziland">Swaziland</option>
                    <option value="Sweden">Sweden</option>
                    <option value="Switzerland">Switzerland</option>
                    <option value="Syria">Syria</option>
                    <option value="Tahiti">Tahiti</option>
                    <option value="Taiwan">Taiwan</option>
                    <option value="Tajikistan">Tajikistan</option>
                    <option value="Tanzania">Tanzania</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Togo">Togo</option>
                    <option value="Tokelau">Tokelau</option>
                    <option value="Tonga">Tonga</option>
                    <option value="Trinidad &amp; Tobago">Trinidad &amp; Tobago</option>
                    <option value="Tunisia">Tunisia</option>
                    <option value="Turkey">Turkey</option>
                    <option value="Turkmenistan">Turkmenistan</option>
                    <option value="Turks &amp; Caicos Is">Turks &amp; Caicos Is</option>
                    <option value="Tuvalu">Tuvalu</option>
                    <option value="Uganda">Uganda</option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="Ukraine">Ukraine</option>
                    <option value="United Arab Erimates">United Arab Emirates</option>
                    <option value="United States of America">United States of America</option>
                    <option value="Uraguay">Uruguay</option>
                    <option value="Uzbekistan">Uzbekistan</option>
                    <option value="Vanuatu">Vanuatu</option>
                    <option value="Vatican City State">Vatican City State</option>
                    <option value="Venezuela">Venezuela</option>
                    <option value="Vietnam">Vietnam</option>
                    <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                    <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                    <option value="Wake Island">Wake Island</option>
                    <option value="Wallis &amp; Futana Is">Wallis &amp; Futana Is</option>
                    <option value="Yemen">Yemen</option>
                    <option value="Zaire">Zaire</option>
                    <option value="Zambia">Zambia</option>
                    <option value="Zimbabwe">Zimbabwe</option>
                  </select>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>State <c class="req">*</c></label>
                  <input id="student_state" type="" name="state" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>City <c class="req">*</c></label>
                  <input type="" name="city" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Zip Code <c class="req">*</c></label>
                  <input type="" name="zip_code" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Gender <c class="req">*</c></label>
                  <select id="student_gender" class="form-control" name="gender" required>
                    <option value="" selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Date of Birth <c class="req">*</c></label>
                  <input type="date" name="date_of_birth" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Place of Birth <c class="req">*</c></label>
                  <input type="" name="place_of_birth" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Country of Birth <c class="req">*</c></label>
                  <select class="form-control" name="country_of_birth" required>
                    <option value="">Select Country of Birth</option>
                    <option value="Afganistan">Afghanistan</option>
                    <option value="Albania">Albania</option>
                    <option value="Algeria">Algeria</option>
                    <option value="American Samoa">American Samoa</option>
                    <option value="Andorra">Andorra</option>
                    <option value="Angola">Angola</option>
                    <option value="Anguilla">Anguilla</option>
                    <option value="Antigua &amp; Barbuda">Antigua &amp; Barbuda</option>
                    <option value="Argentina">Argentina</option>
                    <option value="Armenia">Armenia</option>
                    <option value="Aruba">Aruba</option>
                    <option value="Australia">Australia</option>
                    <option value="Austria">Austria</option>
                    <option value="Azerbaijan">Azerbaijan</option>
                    <option value="Bahamas">Bahamas</option>
                    <option value="Bahrain">Bahrain</option>
                    <option value="Bangladesh">Bangladesh</option>
                    <option value="Barbados">Barbados</option>
                    <option value="Belarus">Belarus</option>
                    <option value="Belgium">Belgium</option>
                    <option value="Belize">Belize</option>
                    <option value="Benin">Benin</option>
                    <option value="Bermuda">Bermuda</option>
                    <option value="Bhutan">Bhutan</option>
                    <option value="Bolivia">Bolivia</option>
                    <option value="Bonaire">Bonaire</option>
                    <option value="Bosnia &amp; Herzegovina">Bosnia &amp; Herzegovina</option>
                    <option value="Botswana">Botswana</option>
                    <option value="Brazil">Brazil</option>
                    <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
                    <option value="Brunei">Brunei</option>
                    <option value="Bulgaria">Bulgaria</option>
                    <option value="Burkina Faso">Burkina Faso</option>
                    <option value="Burundi">Burundi</option>
                    <option value="Cambodia">Cambodia</option>
                    <option value="Cameroon">Cameroon</option>
                    <option value="Canada">Canada</option>
                    <option value="Canary Islands">Canary Islands</option>
                    <option value="Cape Verde">Cape Verde</option>
                    <option value="Cayman Islands">Cayman Islands</option>
                    <option value="Central African Republic">Central African Republic</option>
                    <option value="Chad">Chad</option>
                    <option value="Channel Islands">Channel Islands</option>
                    <option value="Chile">Chile</option>
                    <option value="China">China</option>
                    <option value="Christmas Island">Christmas Island</option>
                    <option value="Cocos Island">Cocos Island</option>
                    <option value="Colombia">Colombia</option>
                    <option value="Comoros">Comoros</option>
                    <option value="Congo">Congo</option>
                    <option value="Cook Islands">Cook Islands</option>
                    <option value="Costa Rica">Costa Rica</option>
                    <option value="Cote DIvoire">Cote DIvoire</option>
                    <option value="Croatia">Croatia</option>
                    <option value="Cuba">Cuba</option>
                    <option value="Curaco">Curacao</option>
                    <option value="Cyprus">Cyprus</option>
                    <option value="Czech Republic">Czech Republic</option>
                    <option value="Denmark">Denmark</option>
                    <option value="Djibouti">Djibouti</option>
                    <option value="Dominica">Dominica</option>
                    <option value="Dominican Republic">Dominican Republic</option>
                    <option value="East Timor">East Timor</option>
                    <option value="Ecuador">Ecuador</option>
                    <option value="Egypt">Egypt</option>
                    <option value="El Salvador">El Salvador</option>
                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                    <option value="Eritrea">Eritrea</option>
                    <option value="Estonia">Estonia</option>
                    <option value="Ethiopia">Ethiopia</option>
                    <option value="Falkland Islands">Falkland Islands</option>
                    <option value="Faroe Islands">Faroe Islands</option>
                    <option value="Fiji">Fiji</option>
                    <option value="Finland">Finland</option>
                    <option value="France">France</option>
                    <option value="French Guiana">French Guiana</option>
                    <option value="French Polynesia">French Polynesia</option>
                    <option value="French Southern Ter">French Southern Ter</option>
                    <option value="Gabon">Gabon</option>
                    <option value="Gambia">Gambia</option>
                    <option value="Georgia">Georgia</option>
                    <option value="Germany">Germany</option>
                    <option value="Ghana">Ghana</option>
                    <option value="Gibraltar">Gibraltar</option>
                    <option value="Great Britain">Great Britain</option>
                    <option value="Greece">Greece</option>
                    <option value="Greenland">Greenland</option>
                    <option value="Grenada">Grenada</option>
                    <option value="Guadeloupe">Guadeloupe</option>
                    <option value="Guam">Guam</option>
                    <option value="Guatemala">Guatemala</option>
                    <option value="Guinea">Guinea</option>
                    <option value="Guyana">Guyana</option>
                    <option value="Haiti">Haiti</option>
                    <option value="Hawaii">Hawaii</option>
                    <option value="Honduras">Honduras</option>
                    <option value="Hong Kong">Hong Kong</option>
                    <option value="Hungary">Hungary</option>
                    <option value="Iceland">Iceland</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="India">India</option>
                    <option value="Iran">Iran</option>
                    <option value="Iraq">Iraq</option>
                    <option value="Ireland">Ireland</option>
                    <option value="Isle of Man">Isle of Man</option>
                    <option value="Israel">Israel</option>
                    <option value="Italy">Italy</option>
                    <option value="Jamaica">Jamaica</option>
                    <option value="Japan">Japan</option>
                    <option value="Jordan">Jordan</option>
                    <option value="Kazakhstan">Kazakhstan</option>
                    <option value="Kenya">Kenya</option>
                    <option value="Kiribati">Kiribati</option>
                    <option value="Korea North">Korea North</option>
                    <option value="Korea Sout">Korea South</option>
                    <option value="Kuwait">Kuwait</option>
                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                    <option value="Laos">Laos</option>
                    <option value="Latvia">Latvia</option>
                    <option value="Lebanon">Lebanon</option>
                    <option value="Lesotho">Lesotho</option>
                    <option value="Liberia">Liberia</option>
                    <option value="Libya">Libya</option>
                    <option value="Liechtenstein">Liechtenstein</option>
                    <option value="Lithuania">Lithuania</option>
                    <option value="Luxembourg">Luxembourg</option>
                    <option value="Macau">Macau</option>
                    <option value="Macedonia">Macedonia</option>
                    <option value="Madagascar">Madagascar</option>
                    <option value="Malaysia">Malaysia</option>
                    <option value="Malawi">Malawi</option>
                    <option value="Maldives">Maldives</option>
                    <option value="Mali">Mali</option>
                    <option value="Malta">Malta</option>
                    <option value="Marshall Islands">Marshall Islands</option>
                    <option value="Martinique">Martinique</option>
                    <option value="Mauritania">Mauritania</option>
                    <option value="Mauritius">Mauritius</option>
                    <option value="Mayotte">Mayotte</option>
                    <option value="Mexico">Mexico</option>
                    <option value="Midway Islands">Midway Islands</option>
                    <option value="Moldova">Moldova</option>
                    <option value="Monaco">Monaco</option>
                    <option value="Mongolia">Mongolia</option>
                    <option value="Montserrat">Montserrat</option>
                    <option value="Morocco">Morocco</option>
                    <option value="Mozambique">Mozambique</option>
                    <option value="Myanmar">Myanmar</option>
                    <option value="Nambia">Nambia</option>
                    <option value="Nauru">Nauru</option>
                    <option value="Nepal">Nepal</option>
                    <option value="Netherland Antilles">Netherland Antilles</option>
                    <option value="Netherlands">Netherlands (Holland, Europe)</option>
                    <option value="Nevis">Nevis</option>
                    <option value="New Caledonia">New Caledonia</option>
                    <option value="New Zealand">New Zealand</option>
                    <option value="Nicaragua">Nicaragua</option>
                    <option value="Niger">Niger</option>
                    <option selected value="Nigeria">Nigeria</option>
                    <option value="Niue">Niue</option>
                    <option value="Norfolk Island">Norfolk Island</option>
                    <option value="Norway">Norway</option>
                    <option value="Oman">Oman</option>
                    <option value="Pakistan">Pakistan</option>
                    <option value="Palau Island">Palau Island</option>
                    <option value="Palestine">Palestine</option>
                    <option value="Panama">Panama</option>
                    <option value="Papua New Guinea">Papua New Guinea</option>
                    <option value="Paraguay">Paraguay</option>
                    <option value="Peru">Peru</option>
                    <option value="Phillipines">Philippines</option>
                    <option value="Pitcairn Island">Pitcairn Island</option>
                    <option value="Poland">Poland</option>
                    <option value="Portugal">Portugal</option>
                    <option value="Puerto Rico">Puerto Rico</option>
                    <option value="Qatar">Qatar</option>
                    <option value="Republic of Montenegro">Republic of Montenegro</option>
                    <option value="Republic of Serbia">Republic of Serbia</option>
                    <option value="Reunion">Reunion</option>
                    <option value="Romania">Romania</option>
                    <option value="Russia">Russia</option>
                    <option value="Rwanda">Rwanda</option>
                    <option value="St Barthelemy">St Barthelemy</option>
                    <option value="St Eustatius">St Eustatius</option>
                    <option value="St Helena">St Helena</option>
                    <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                    <option value="St Lucia">St Lucia</option>
                    <option value="St Maarten">St Maarten</option>
                    <option value="St Pierre &amp; Miquelon">St Pierre &amp; Miquelon</option>
                    <option value="St Vincent &amp; Grenadines">St Vincent &amp; Grenadines</option>
                    <option value="Saipan">Saipan</option>
                    <option value="Samoa">Samoa</option>
                    <option value="Samoa American">Samoa American</option>
                    <option value="San Marino">San Marino</option>
                    <option value="Sao Tome &amp; Principe">Sao Tome &amp; Principe</option>
                    <option value="Saudi Arabia">Saudi Arabia</option>
                    <option value="Senegal">Senegal</option>
                    <option value="Seychelles">Seychelles</option>
                    <option value="Sierra Leone">Sierra Leone</option>
                    <option value="Singapore">Singapore</option>
                    <option value="Slovakia">Slovakia</option>
                    <option value="Slovenia">Slovenia</option>
                    <option value="Solomon Islands">Solomon Islands</option>
                    <option value="Somalia">Somalia</option>
                    <option value="South Africa">South Africa</option>
                    <option value="Spain">Spain</option>
                    <option value="Sri Lanka">Sri Lanka</option>
                    <option value="Sudan">Sudan</option>
                    <option value="Suriname">Suriname</option>
                    <option value="Swaziland">Swaziland</option>
                    <option value="Sweden">Sweden</option>
                    <option value="Switzerland">Switzerland</option>
                    <option value="Syria">Syria</option>
                    <option value="Tahiti">Tahiti</option>
                    <option value="Taiwan">Taiwan</option>
                    <option value="Tajikistan">Tajikistan</option>
                    <option value="Tanzania">Tanzania</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Togo">Togo</option>
                    <option value="Tokelau">Tokelau</option>
                    <option value="Tonga">Tonga</option>
                    <option value="Trinidad &amp; Tobago">Trinidad &amp; Tobago</option>
                    <option value="Tunisia">Tunisia</option>
                    <option value="Turkey">Turkey</option>
                    <option value="Turkmenistan">Turkmenistan</option>
                    <option value="Turks &amp; Caicos Is">Turks &amp; Caicos Is</option>
                    <option value="Tuvalu">Tuvalu</option>
                    <option value="Uganda">Uganda</option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="Ukraine">Ukraine</option>
                    <option value="United Arab Erimates">United Arab Emirates</option>
                    <option value="United States of America">United States of America</option>
                    <option value="Uraguay">Uruguay</option>
                    <option value="Uzbekistan">Uzbekistan</option>
                    <option value="Vanuatu">Vanuatu</option>
                    <option value="Vatican City State">Vatican City State</option>
                    <option value="Venezuela">Venezuela</option>
                    <option value="Vietnam">Vietnam</option>
                    <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                    <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                    <option value="Wake Island">Wake Island</option>
                    <option value="Wallis &amp; Futana Is">Wallis &amp; Futana Is</option>
                    <option value="Yemen">Yemen</option>
                    <option value="Zaire">Zaire</option>
                    <option value="Zambia">Zambia</option>
                    <option value="Zimbabwe">Zimbabwe</option>
                  </select>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Ethnicity (For statistical analysis only, not used in admission process) <c class="req">*</c></label>
                  <select class="form-control" name="ethnicity" required>
                    <option value="" selected>Select Ethnicity</option>
                    <option value="African">African</option>
                    <option value="Caucasian">Caucasian</option>
                    <option value="Asian">Asian</option>
                    <option value="Hispanic">Hispanic</option>
                    <option value="Native American">Native American</option>
                    <option value="Others">Others</option>
                  </select>
                </div>


                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Religion <c class="req">*</c></label>
                  <select id="student_religion" class="form-control" name="religion" required>
                    <option value="" selected>Select Religion</option>
                    <option value="Christianity">Christianity</option>
                    <option value="Islam">Islam</option>
                    <option value="Hinduism">Hinduism</option>
                    <option value="Buddhism">Buddhism</option>
                    <option value="Judaism">Judaism</option>
                    <option value="Others">Others</option>
                  </select>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Applying to <c class="req">*</c></label>
                  <select id="student_class" class="form-control" name="class" required>
                    <option value="" selected>Select Class</option>
                    <?php
                    $sl3 = mysqli_query($con, "SELECT * FROM class");
                    while ($sh13 = mysqli_fetch_array($sl3)) {
                      $class = $sh13['class'];
                      $sn = $sh13['sn'];
                    ?>
                      <option value="<?php echo $sn ?>"><?php echo $class ?></option>
                    <?php
                    }
                    ?>
                  </select>
                </div>


                <div class="mt-4 col-lg-6 col-md-6">
                  <label>For the School Year <c class="req">*</c></label>
                  <select id="student_class" class="form-control" name="session" required>
                    <option value="" selected>Select Session</option>
                    <?php
                    $sl3 = mysqli_query($con, "SELECT * FROM session");
                    while ($sh13 = mysqli_fetch_array($sl3)) {
                      $session = $sh13['session'];
                    ?>
                      <option value="<?php echo $session ?>"><?php echo $session ?></option>
                    <?php
                    }
                    ?>
                  </select>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Choice of Residence <c class="req">*</c></label>
                  <select class="form-control" name="choice_of_residence" required>
                    <option value="" selected>Select Choice of Residence</option>
                    <option value="School">School</option>
                    <option value="Boarding">Boarding</option>
                  </select>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <p class="text-center">
                    <button type="submit" name="login" class="btn btn-lg" id="btn"><span class="glyphicon glyphicon-log-in"></span> Proceed</button>
                  </p>
                </div>

              </div>
            </form>




            <form id="previous_school_data" class="loading forms previous_school" method="POST">
              <h3 class="text-center">Previous School Information</h3>
              <div class="row">
                <input type="hidden" name="title" value="Previous School Information">
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Name of Previous School <c class="req">*</c></label>
                  <input type="" name="previous_school_name" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Address line <c class="req">*</c></label>
                  <input type="" name="previous_school_address" class="form-control" required>
                </div>


                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Country <c class="req">*</c></label>
                  <select class="form-control" name="previous_school_country" required>
                    <option value="">Select Country</option>
                    <option value="Afganistan">Afghanistan</option>
                    <option value="Albania">Albania</option>
                    <option value="Algeria">Algeria</option>
                    <option value="American Samoa">American Samoa</option>
                    <option value="Andorra">Andorra</option>
                    <option value="Angola">Angola</option>
                    <option value="Anguilla">Anguilla</option>
                    <option value="Antigua &amp; Barbuda">Antigua &amp; Barbuda</option>
                    <option value="Argentina">Argentina</option>
                    <option value="Armenia">Armenia</option>
                    <option value="Aruba">Aruba</option>
                    <option value="Australia">Australia</option>
                    <option value="Austria">Austria</option>
                    <option value="Azerbaijan">Azerbaijan</option>
                    <option value="Bahamas">Bahamas</option>
                    <option value="Bahrain">Bahrain</option>
                    <option value="Bangladesh">Bangladesh</option>
                    <option value="Barbados">Barbados</option>
                    <option value="Belarus">Belarus</option>
                    <option value="Belgium">Belgium</option>
                    <option value="Belize">Belize</option>
                    <option value="Benin">Benin</option>
                    <option value="Bermuda">Bermuda</option>
                    <option value="Bhutan">Bhutan</option>
                    <option value="Bolivia">Bolivia</option>
                    <option value="Bonaire">Bonaire</option>
                    <option value="Bosnia &amp; Herzegovina">Bosnia &amp; Herzegovina</option>
                    <option value="Botswana">Botswana</option>
                    <option value="Brazil">Brazil</option>
                    <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
                    <option value="Brunei">Brunei</option>
                    <option value="Bulgaria">Bulgaria</option>
                    <option value="Burkina Faso">Burkina Faso</option>
                    <option value="Burundi">Burundi</option>
                    <option value="Cambodia">Cambodia</option>
                    <option value="Cameroon">Cameroon</option>
                    <option value="Canada">Canada</option>
                    <option value="Canary Islands">Canary Islands</option>
                    <option value="Cape Verde">Cape Verde</option>
                    <option value="Cayman Islands">Cayman Islands</option>
                    <option value="Central African Republic">Central African Republic</option>
                    <option value="Chad">Chad</option>
                    <option value="Channel Islands">Channel Islands</option>
                    <option value="Chile">Chile</option>
                    <option value="China">China</option>
                    <option value="Christmas Island">Christmas Island</option>
                    <option value="Cocos Island">Cocos Island</option>
                    <option value="Colombia">Colombia</option>
                    <option value="Comoros">Comoros</option>
                    <option value="Congo">Congo</option>
                    <option value="Cook Islands">Cook Islands</option>
                    <option value="Costa Rica">Costa Rica</option>
                    <option value="Cote DIvoire">Cote DIvoire</option>
                    <option value="Croatia">Croatia</option>
                    <option value="Cuba">Cuba</option>
                    <option value="Curaco">Curacao</option>
                    <option value="Cyprus">Cyprus</option>
                    <option value="Czech Republic">Czech Republic</option>
                    <option value="Denmark">Denmark</option>
                    <option value="Djibouti">Djibouti</option>
                    <option value="Dominica">Dominica</option>
                    <option value="Dominican Republic">Dominican Republic</option>
                    <option value="East Timor">East Timor</option>
                    <option value="Ecuador">Ecuador</option>
                    <option value="Egypt">Egypt</option>
                    <option value="El Salvador">El Salvador</option>
                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                    <option value="Eritrea">Eritrea</option>
                    <option value="Estonia">Estonia</option>
                    <option value="Ethiopia">Ethiopia</option>
                    <option value="Falkland Islands">Falkland Islands</option>
                    <option value="Faroe Islands">Faroe Islands</option>
                    <option value="Fiji">Fiji</option>
                    <option value="Finland">Finland</option>
                    <option value="France">France</option>
                    <option value="French Guiana">French Guiana</option>
                    <option value="French Polynesia">French Polynesia</option>
                    <option value="French Southern Ter">French Southern Ter</option>
                    <option value="Gabon">Gabon</option>
                    <option value="Gambia">Gambia</option>
                    <option value="Georgia">Georgia</option>
                    <option value="Germany">Germany</option>
                    <option value="Ghana">Ghana</option>
                    <option value="Gibraltar">Gibraltar</option>
                    <option value="Great Britain">Great Britain</option>
                    <option value="Greece">Greece</option>
                    <option value="Greenland">Greenland</option>
                    <option value="Grenada">Grenada</option>
                    <option value="Guadeloupe">Guadeloupe</option>
                    <option value="Guam">Guam</option>
                    <option value="Guatemala">Guatemala</option>
                    <option value="Guinea">Guinea</option>
                    <option value="Guyana">Guyana</option>
                    <option value="Haiti">Haiti</option>
                    <option value="Hawaii">Hawaii</option>
                    <option value="Honduras">Honduras</option>
                    <option value="Hong Kong">Hong Kong</option>
                    <option value="Hungary">Hungary</option>
                    <option value="Iceland">Iceland</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="India">India</option>
                    <option value="Iran">Iran</option>
                    <option value="Iraq">Iraq</option>
                    <option value="Ireland">Ireland</option>
                    <option value="Isle of Man">Isle of Man</option>
                    <option value="Israel">Israel</option>
                    <option value="Italy">Italy</option>
                    <option value="Jamaica">Jamaica</option>
                    <option value="Japan">Japan</option>
                    <option value="Jordan">Jordan</option>
                    <option value="Kazakhstan">Kazakhstan</option>
                    <option value="Kenya">Kenya</option>
                    <option value="Kiribati">Kiribati</option>
                    <option value="Korea North">Korea North</option>
                    <option value="Korea Sout">Korea South</option>
                    <option value="Kuwait">Kuwait</option>
                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                    <option value="Laos">Laos</option>
                    <option value="Latvia">Latvia</option>
                    <option value="Lebanon">Lebanon</option>
                    <option value="Lesotho">Lesotho</option>
                    <option value="Liberia">Liberia</option>
                    <option value="Libya">Libya</option>
                    <option value="Liechtenstein">Liechtenstein</option>
                    <option value="Lithuania">Lithuania</option>
                    <option value="Luxembourg">Luxembourg</option>
                    <option value="Macau">Macau</option>
                    <option value="Macedonia">Macedonia</option>
                    <option value="Madagascar">Madagascar</option>
                    <option value="Malaysia">Malaysia</option>
                    <option value="Malawi">Malawi</option>
                    <option value="Maldives">Maldives</option>
                    <option value="Mali">Mali</option>
                    <option value="Malta">Malta</option>
                    <option value="Marshall Islands">Marshall Islands</option>
                    <option value="Martinique">Martinique</option>
                    <option value="Mauritania">Mauritania</option>
                    <option value="Mauritius">Mauritius</option>
                    <option value="Mayotte">Mayotte</option>
                    <option value="Mexico">Mexico</option>
                    <option value="Midway Islands">Midway Islands</option>
                    <option value="Moldova">Moldova</option>
                    <option value="Monaco">Monaco</option>
                    <option value="Mongolia">Mongolia</option>
                    <option value="Montserrat">Montserrat</option>
                    <option value="Morocco">Morocco</option>
                    <option value="Mozambique">Mozambique</option>
                    <option value="Myanmar">Myanmar</option>
                    <option value="Nambia">Nambia</option>
                    <option value="Nauru">Nauru</option>
                    <option value="Nepal">Nepal</option>
                    <option value="Netherland Antilles">Netherland Antilles</option>
                    <option value="Netherlands">Netherlands (Holland, Europe)</option>
                    <option value="Nevis">Nevis</option>
                    <option value="New Caledonia">New Caledonia</option>
                    <option value="New Zealand">New Zealand</option>
                    <option value="Nicaragua">Nicaragua</option>
                    <option value="Niger">Niger</option>
                    <option selected value="Nigeria">Nigeria</option>
                    <option value="Niue">Niue</option>
                    <option value="Norfolk Island">Norfolk Island</option>
                    <option value="Norway">Norway</option>
                    <option value="Oman">Oman</option>
                    <option value="Pakistan">Pakistan</option>
                    <option value="Palau Island">Palau Island</option>
                    <option value="Palestine">Palestine</option>
                    <option value="Panama">Panama</option>
                    <option value="Papua New Guinea">Papua New Guinea</option>
                    <option value="Paraguay">Paraguay</option>
                    <option value="Peru">Peru</option>
                    <option value="Phillipines">Philippines</option>
                    <option value="Pitcairn Island">Pitcairn Island</option>
                    <option value="Poland">Poland</option>
                    <option value="Portugal">Portugal</option>
                    <option value="Puerto Rico">Puerto Rico</option>
                    <option value="Qatar">Qatar</option>
                    <option value="Republic of Montenegro">Republic of Montenegro</option>
                    <option value="Republic of Serbia">Republic of Serbia</option>
                    <option value="Reunion">Reunion</option>
                    <option value="Romania">Romania</option>
                    <option value="Russia">Russia</option>
                    <option value="Rwanda">Rwanda</option>
                    <option value="St Barthelemy">St Barthelemy</option>
                    <option value="St Eustatius">St Eustatius</option>
                    <option value="St Helena">St Helena</option>
                    <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                    <option value="St Lucia">St Lucia</option>
                    <option value="St Maarten">St Maarten</option>
                    <option value="St Pierre &amp; Miquelon">St Pierre &amp; Miquelon</option>
                    <option value="St Vincent &amp; Grenadines">St Vincent &amp; Grenadines</option>
                    <option value="Saipan">Saipan</option>
                    <option value="Samoa">Samoa</option>
                    <option value="Samoa American">Samoa American</option>
                    <option value="San Marino">San Marino</option>
                    <option value="Sao Tome &amp; Principe">Sao Tome &amp; Principe</option>
                    <option value="Saudi Arabia">Saudi Arabia</option>
                    <option value="Senegal">Senegal</option>
                    <option value="Seychelles">Seychelles</option>
                    <option value="Sierra Leone">Sierra Leone</option>
                    <option value="Singapore">Singapore</option>
                    <option value="Slovakia">Slovakia</option>
                    <option value="Slovenia">Slovenia</option>
                    <option value="Solomon Islands">Solomon Islands</option>
                    <option value="Somalia">Somalia</option>
                    <option value="South Africa">South Africa</option>
                    <option value="Spain">Spain</option>
                    <option value="Sri Lanka">Sri Lanka</option>
                    <option value="Sudan">Sudan</option>
                    <option value="Suriname">Suriname</option>
                    <option value="Swaziland">Swaziland</option>
                    <option value="Sweden">Sweden</option>
                    <option value="Switzerland">Switzerland</option>
                    <option value="Syria">Syria</option>
                    <option value="Tahiti">Tahiti</option>
                    <option value="Taiwan">Taiwan</option>
                    <option value="Tajikistan">Tajikistan</option>
                    <option value="Tanzania">Tanzania</option>
                    <option value="Thailand">Thailand</option>
                    <option value="Togo">Togo</option>
                    <option value="Tokelau">Tokelau</option>
                    <option value="Tonga">Tonga</option>
                    <option value="Trinidad &amp; Tobago">Trinidad &amp; Tobago</option>
                    <option value="Tunisia">Tunisia</option>
                    <option value="Turkey">Turkey</option>
                    <option value="Turkmenistan">Turkmenistan</option>
                    <option value="Turks &amp; Caicos Is">Turks &amp; Caicos Is</option>
                    <option value="Tuvalu">Tuvalu</option>
                    <option value="Uganda">Uganda</option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="Ukraine">Ukraine</option>
                    <option value="United Arab Erimates">United Arab Emirates</option>
                    <option value="United States of America">United States of America</option>
                    <option value="Uraguay">Uruguay</option>
                    <option value="Uzbekistan">Uzbekistan</option>
                    <option value="Vanuatu">Vanuatu</option>
                    <option value="Vatican City State">Vatican City State</option>
                    <option value="Venezuela">Venezuela</option>
                    <option value="Vietnam">Vietnam</option>
                    <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                    <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                    <option value="Wake Island">Wake Island</option>
                    <option value="Wallis &amp; Futana Is">Wallis &amp; Futana Is</option>
                    <option value="Yemen">Yemen</option>
                    <option value="Zaire">Zaire</option>
                    <option value="Zambia">Zambia</option>
                    <option value="Zimbabwe">Zimbabwe</option>
                  </select>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>State <c class="req">*</c></label>
                  <input type="" name="previous_school_state" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>City <c class="req">*</c></label>
                  <input type="" name="previous_school_city" class="form-control" required>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Zip Code <c class="req">*</c></label>
                  <input type="" name="previous_school_zip" class="form-control" required>
                </div>


                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Present Grade <c class="req">*</c></label>
                  <select class="form-control" name="present_class" required>
                    <option value="" selected>Select Present Grade</option>
                    <?php
                    $sl3 = mysqli_query($con, "SELECT * FROM class");
                    while ($sh13 = mysqli_fetch_array($sl3)) {
                      $class = $sh13['class'];
                      $sn = $sh13['sn'];
                    ?>
                      <option value="<?php echo $sn ?>"><?php echo $class ?></option>
                    <?php
                    }
                    ?>
                  </select>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Year Attended <c class="req">*</c></label>
                  <input type="text" name="year_attended_previous_school" class="form-control" required>
                </div>
                <div class="mt-4 col-lg-12 col-md-12">
                  <p class="text-center">
                    <button type="button" onclick="Back('personal_data')" class="bg-danger btn btn-danger btn-lg"><span class="glyphicon glyphicon-arrow-left"></span> Back</button>
                    <button type="submit" class="btn btn-lg"><span class="glyphicon glyphicon-log-in"></span> Proceed</button>
                  </p>
                </div>

              </div>
            </form>





            <form id="parent_data" class="loading forms parent" method="POST">
              <h3 class="text-center">Parent and Guardian Information</h3>
              <div class="row">
                <input type="hidden" name="title" value="Parent and Guardian Information">
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Title <c class="req">*</c></label>
                  <select class="form-control" name="guardian_title" required>
                    <option value="">Select Title</option>
                    <option value="Dr">Dr</option>
                    <option value="Mr">Mr</option>
                    <option value="Mrs">Mrs</option>
                    <option value="Ms">Ms</option>
                    <option value="Miss">Miss</option>
                  </select>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>First Name <c class="req">*</c></label>
                  <input type="" name="guardian_first_name" class="form-control" required>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Last Name <c class="req">*</c></label>
                  <input type="" name="guardian_last_name" class="form-control" required>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Phone/Mobile <c class="req">*</c></label>
                  <input type="tel" name="guardian_mobile" class="form-control" required>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Email <c class="req">*</c></label>
                  <input type="email" name="guardian_email" class="form-control" required>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Relationship to child <c class="req">*</c></label>
                  <select class="form-control" name="guardian_relationship_to_child" required>
                    <option value="">Select Relationship to child</option>
                    <option value="Father">Father</option>
                    <option value="Mother">Mother</option>
                    <option value="Guardian">Guardian</option>
                    <option value="Others">Others</option>
                  </select>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Occupation <c class="req">*</c></label>
                  <input type="text" name="guardian_occupation" class="form-control" required>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Are you or your spouse an alumni of <?= $auth->Web('name') ?>? <c class="req">*</c></label>
                  <select onchange="Alumni(this.value)" class="form-control" name="is_guardian_alumni" required>
                    <option value="">Alumni</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                  </select>
                </div>



                <div class="alumi_div loading mt-4 col-lg-6 col-md-6">
                  <label>Alumni First Name <c class="req">*</c></label>
                  <input type="" name="alumni_first_name" class="form-control alumni_input">
                </div>
                <div class="alumi_div loading mt-4 col-lg-6 col-md-6">
                  <label>Alumni Last Name <c class="req">*</c></label>
                  <input type="" name="alumni_last_name" class="form-control alumni_input">
                </div>
                <div class="alumi_div loading mt-4 col-lg-6 col-md-6">
                  <label>Alumni Relationship to applicant <c class="req">*</c></label>
                  <input type="" name="alumni_relationship_to_applicant" class="form-control alumni_input">
                </div>
                <div class="alumi_div loading mt-4 col-lg-6 col-md-6">
                  <label>Graduation Year <c class="req">*</c></label>
                  <input type="" name="graduation_year" class="form-control alumni_input">
                </div>
                <div class="mt-4 col-lg-12 col-md-12">
                  <p class="text-center">
                    <button type="button" onclick="Back('previous_school_data')" class="bg-danger btn btn-danger btn-lg"><span class="glyphicon glyphicon-arrow-left"></span> Back</button>
                    <button type="submit" class="btn btn-lg"><span class="glyphicon glyphicon-log-in"></span> Proceed</button>
                  </p>
                </div>

              </div>
            </form>


            <form id="parent_statement_data" class="loading forms parent_statement" method="POST">
              <h3 class="text-center">Parent/Guardian Statement</h3>
              <div class="row">
                <input type="hidden" name="title" value="Parent/Guardian Statement">
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>What are you expecting of <?= $auth->Web('name') ?> for your child? <c class="req">*</c></label>
                  <textarea class="form-control" name="parent_expectation" placeholder="Max 450 words"></textarea>
                </div>


                <div class="mt-4 col-lg-6 col-md-6">
                  <label>What are the most and least effective methods of disciplining your child?<c class="req">*</c></label>
                  <textarea class="form-control" name="discipline_method" placeholder="Max 450 words"></textarea>
                </div>


                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Has the applicant ever been suspended, expelled or withdrawn from school for any reason? <c class="req">*</c></label>
                  <select class="form-control" name="guardian_relationship_to_child" required>
                    <option value="">Select an option</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                  </select>
                </div>


                <div class="mt-4 col-lg-6 col-md-6">
                  <label>What are your child’s favorite hobbies, sports, interests, etc.?<c class="req">*</c></label>
                  <textarea class="form-control" name="child_hobbies" placeholder="Max 450 words"></textarea>
                </div>

                <div class="mt-4 col-lg-6 col-md-6">
                  <label>How did you find out about <?= $auth->Web('name') ?>? </label>
                  <input type="" name="guardian_first_name" class="form-control">
                </div>


                <div class="mt-4 col-lg-12 col-md-12">
                  <p class="text-center">
                    <button type="button" onclick="Back('parent_data')" class="bg-danger btn btn-danger btn-lg"><span class="glyphicon glyphicon-arrow-left"></span> Back</button>
                    <button type="submit" class="btn btn-lg"><span class="glyphicon glyphicon-log-in"></span> Proceed</button>
                  </p>
                </div>

              </div>
            </form>



            <form id="sign_data" class="loading forms sign" method="POST">
              <h3 class="text-center">Electronic Signature</h3>
              <input type="hidden" name="title" value="Electronic Signature">
              <p>
                I hereby make application to <?= $auth->Web('name') ?>. I am fully aware that if I am admitted,
                I will be expected to comply with all the regulations of the school.
                I attest that the above information is true and accurate knowing fully well that false declaration and misrepresentation of facts can lead to disqualification of my admission at any point in time in the course of my studentship.
              </p>
              <div class="row">
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>I agree <c class="req">*</c></label>
                  <select onchange="Agree(this.value)" id="agree_val" class="form-control" name="electronic_signature_agreement" required>
                    <option value="">Select an option</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                  </select>
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Signature (Type name of parent/guardian. The electronic signature below and its related fields are treated by <?= $auth->Web('name') ?> like a physical handwritten signature on a paper form.)</label>
                  <input type="" name="guardian_signature" class="form-control">
                </div>
                <div class="mt-4 col-lg-6 col-md-6">
                  <label>Date</label>
                  <input type="date" name="signature_date" class="form-control">
                </div>


                <div class="mt-4 col-lg-12 col-md-12">
                  <p class="text-center">
                    <button type="button" onclick="Back('parent_statement_data')" class="bg-danger btn btn-danger btn-lg"><span class="glyphicon glyphicon-arrow-left"></span> Back</button>
                    <button type="submit" class="final_submit_btn btn btn-lg">
                      <span class="glyphicon glyphicon-log-in"></span>
                      Submit
                    </button>
                  </p>
                </div>

              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
  <script type="text/javascript" src='jquery.js'></script>
  <script src="bootstrap/js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.search_select').select2();
    });
  </script>
  <script type="text/javascript">
    $(window).load(function() {
      $('#panel_1').fadeIn(500)
    })


    function Back(to) {
      $(".forms").hide();
      $("#" + to).show(100);
    }
    $(document).ready(function() {
      // Intercept the form submission event
      $('.forms').submit(function(event) {
        event.preventDefault();
        $(".forms").hide();
        $(".final_submit_btn").attr("disabled", true);
        if ($('#agree_val').val() == "Yes") {
          $(".final_submit_btn").attr("disabled", false);
        }
        var formId = $(this).attr('id');
        // console.log(formId);
        if (formId == "personal_data") {
          $("#previous_school_data").show(100);
        } else if (formId == "previous_school_data") {
          $("#parent_data").show(100);
        } else if (formId == "parent_data") {
          $("#parent_statement_data").show(100);
        } else if (formId == "parent_statement_data") {
          $("#sign_data").show(100);
        } else if (formId == "sign_data") {
          // Form submission
          var student_data = $("#personal_data").serializeArray();
          var student_data = $("#personal_data").serializeArray();
          var formDataArray = [];
          $('form').each(function() {
            var formData = $(this).serializeArray();
            formDataArray.push(formData);
          });
          $.ajax({
            type: 'POST',
            url: 'submit.php',
            data: {
              student_data: student_data,
              formDataArray: formDataArray
            },
            success: function(response) {
              console.log(response);
              var res = JSON.parse(response);
              var status = res.status
              var message = res.message
              if (status == "success") {
                var link = res.link;
                location.href = link;
              } else {
                alert(message);
              }
            },
            error: function(xhr, status, error) {
              console.error(error);
            }
          });



        } else {
          $("#personal_data").show(100);
        }
      });
    });


    function Alumni(x) {
      $(".alumi_div").hide();
      $(".alumni_input").attr("required", false);
      if (x == "Yes") {
        $(".alumi_div").show();
        $(".alumni_input").attr("required", true);
      }
    }

    function Agree(x) {
      $(".final_submit_btn").attr("disabled", true);
      if (x == "Yes") {
        $(".final_submit_btn").attr("disabled", false);
      }
    }
  </script>
</body>

</html>