<?php
include "class2.php";
$call_status = $message = "error";
$link = "";
if (isset($_POST['formDataArray'])) {
    $student_data = $_POST['student_data'];
    $formDataArray = $_POST['formDataArray'];
    // Initialize an array to hold the combined form data
    $combinedFormData = array();
    // Loop through each form's data
    foreach ($formDataArray as $formData) {
        $title = null;
        $formValues = array();

        foreach ($formData as $field) {
            $name = $field['name'];
            $value = $field['value'];

            if ($name === 'title') {
                $title = $value;
            } else {
                $formValues[$name] = $value;
            }
        }

        // Use the title as the key and the rest of the data as the value
        if ($title !== null) {
            $combinedFormData[$title] = $formValues;
        }
    }
    $det = array();
    foreach ($student_data as $det_data) {
        $name = $det_data['name'];
        $value = $det_data['value'];

        $det[$name] = $value;
    }
    extract($det);
    $fname = trim($first_name);
    $lname = strtoupper(trim($last_name));
    $class = trim($class);
    if ($auth->countall5('applications', 'class', $class, 'lname', $lname) > 0) {
        $call_status = "error";
        $message = "$lname already registered";
    } else {
        $date = date("Y-m-d H:i:s");
        $data = json_encode($combinedFormData);
        $x = mysqli_query($con, "INSERT INTO applications(fname,lname,gender,class,religion,state,country,dob,dates,address,data) 
        VALUES('$fname', '$lname', '$gender', '$class', '$religion', '$state', '$country', '$date_of_birth', '$date', '$address1','$data')");
        if ($x) {
            $sn = $con->insert_id;
            $_SESSION['pay_admission_sn'] = $sn;
            $call_status = "success";
            $message = "Application submitted";
            $link = "https://paystack.com/pay/homajform";
        } else {
            $message = $conn->error;
        }
    }
} else {
    $call_status = "error";
    $message = "No data received";
}
echo json_encode(
    array(
        "status" => $call_status,
        "message" => $message,
        "link" => $link
    )
);
