$(document).ready(function () {
    var db;

    // Open or create the "Homaj" database
    var request = window.indexedDB.open("Homaj", 1);

    request.onerror = function (event) {
        console.error("Database error: " + event.target.errorCode);
    };

    request.onsuccess = function (event) {
        db = event.target.result;

        // You can access the "Homaj" database here
    };

    request.onupgradeneeded = function (event) {
        db = event.target.result;

        // Create the "students" object store with a unique key (ID)
        if (!db.objectStoreNames.contains("students")) {
            var studentsObjectStore = db.createObjectStore("students", { keyPath: "id", unique: true });
            console.log("Students object store created.");
        }

        // Create the "attendance" object store with a non-unique key (ID)
        if (!db.objectStoreNames.contains("attendance")) {
            var attendanceObjectStore = db.createObjectStore("attendance", { autoIncrement: true });
            console.log("Attendance object store created.");
        }
    };


    // Function to insert data into the "students" object store
    function insert1(student, data, table = "students") {
        var transaction = db.transaction([table], "readwrite");
        var objectStore = transaction.objectStore(table);

        // Prepare the data object to be inserted
        var data2 = { id: student, value: data };

        // Perform the insertion
        var request = objectStore.put(data2);

        request.onsuccess = function (event) {
            // alert("Data inserted successfully.");
        };

        request.onerror = function (event) {
            // alert("Error inserting data: " + event.target.errorCode);
        };
    }

    // Function to fetch data by ID from the "students" object store
    function select1(id, callback, table = "students") {
        var transaction = db.transaction([table], "readonly");
        var objectStore = transaction.objectStore(table);

        var request = objectStore.get(id);

        request.onsuccess = function (event) {
            var result = event.target.result;
            if (result) {
                callback(result.value);
            } else {
                callback(null); // Data not found
            }
        };

        request.onerror = function (event) {
            ("Error fetching data: " + event.target.errorCode);
            callback(null); // Error occurred
        };
    }

    // Function to update data by ID in the "students" object store
    function update1(id, newValue, callback) {
        var transaction = db.transaction(["students"], "readwrite");
        var objectStore = transaction.objectStore("students");

        // Check if the data with the provided ID exists
        var getRequest = objectStore.get(id);

        getRequest.onsuccess = function (event) {
            var result = event.target.result;
            if (result) {
                // Update the existing data
                result.value = newValue;

                // Perform the update
                var updateRequest = objectStore.put(result);

                updateRequest.onsuccess = function (event) {
                    console.log("Data updated successfully.");
                    callback(true);
                };

                updateRequest.onerror = function (event) {
                    console.error("Error updating data: " + event.target.errorCode);
                    callback(false); // Error occurred
                };
            } else {
                console.log("Data not found for update.");
                callback(false); // Data not found
            }
        };

        getRequest.onerror = function (event) {
            console.error("Error fetching data for update: " + event.target.errorCode);
            callback(false); // Error occurred
        };
    }

    // Function to delete data by ID from the "students" object store
    function delete1(id, callback) {
        var transaction = db.transaction(["students"], "readwrite");
        var objectStore = transaction.objectStore("students");

        // Perform the deletion
        var deleteRequest = objectStore.delete(id);

        deleteRequest.onsuccess = function (event) {
            console.log("Data deleted successfully.");
            callback(true);
        };

        deleteRequest.onerror = function (event) {
            console.error("Error deleting data: " + event.target.errorCode);
            callback(false); // Error occurred
        };
    }

    // Example usage:
    // Call the functions directly when needed

    // insert1("12345", ["John Doe", "john@example.com", "Computer Science"]);

    // update1("12345", ["Updated Name", "updated@example.com", "Updated Major"], function (success) {
    //     if (success) {
    //         console.log("Data updated successfully.");
    //     } else {
    //         console.log("Data update failed.");
    //     }
    // });
    // delete1("12345", function (success) {
    //     if (success) {
    //         console.log("Data deleted successfully.");
    //     } else {
    //         console.log("Data deletion failed.");
    //     }
    // });




    // Fetch Student data
    $("#account_name").click(function () {
        // Call the deleteDataById function with the ID to be deleted
        var id = $("#reg_number").val(); // Replace with the ID you want to delete
        select1(id, function (result) {
            if (result) {
                console.log("Fetched data:", result);
                var fname = result.fname;
                var lname = result.lname;
                var std_class = result.class;
                var name = fname + " " + lname;



                // Create a Date object for the "Africa/Lagos" time zone
                var currentDate = new Date();
                // Format 1: Jan, 1  2023
                var formattedDate1 = currentDate.toLocaleString('en-US', {
                    timeZone: 'Africa/Lagos',
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
                // Format 2: 12:00:12PM
                var formattedDate2 = currentDate.toLocaleTimeString('en-US', {
                    timeZone: 'Africa/Lagos',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                });
                // Format 3: 230903 (ymd)
                var day = String(currentDate.getDate()).padStart(2, '0');
                var month = String(currentDate.getMonth() + 1).padStart(2, '0');
                var year = String(currentDate.getFullYear()).slice(-2); // Extract the last 2 digits of the year
                var ymd = year + month + day;


                var date_time = formattedDate1 + " " + formattedDate2;
                $(".student_time").html("Date & Time: " + date_time);
                $(".student_name").html(name);

                $("#date_ymd").val(ymd);
                $("#date_date").val(date_time);
                $("#date_name").val(name);
                $("#date_class").val(std_class);

                $(".student_class").html(std_class);
                $(".input_divs").hide();
                $(".user_details").show();
            } else {
                alert(id + " not found.");
            }
        });
    });


    // Mark Present
    $("#MarkPresent").click(function () {
        var id = $("#reg_number").val();
        var ymd = $("#date_ymd").val();
        var date_time = $("#date_date").val();
        var date_name = $("#date_name").val();
        var date_class = $("#date_class").val();


        // Check if student has already been marked for the day
        var transaction = db.transaction(["attendance"], "readonly");
        var studentsObjectStore = transaction.objectStore("attendance");
        var results = [];
        transaction.oncomplete = function (event) {
            // Handle the results array containing matching students
            console.log("Search complete. Matching students:", results);
            var total = results.length;
            if (total > 0) {
                alert(id + " already marked present for today");
            } else {
                var studentData = { 'student': id, 'date': date_time, 'ymd': ymd, 'name': date_name, 'class': date_class };
                insert1(id, studentData, "attendance");
                alert(id + " marked present");
                TodayAttendance();
            }
        };
        transaction.onerror = function (event) {
            console.error("Error searching for students: " + event.target.errorCode);
        };
        studentsObjectStore.openCursor().onsuccess = function (event) {
            var cursor = event.target.result;
            if (cursor) {
                var studentData = cursor.value;
                // Check if the student matches the criteria
                if (studentData.value.student === id && studentData.value.ymd === ymd) {
                    results.push(studentData);
                }
                cursor.continue();
            }
        };
    });



    // Function to search for students based on name and grade
    function TodayAttendance() {
        var transaction = db.transaction(["attendance"], "readonly");
        var studentsObjectStore = transaction.objectStore("attendance");
        var results = [];
        transaction.oncomplete = function (event) {
            // Handle the results array containing matching students
            console.log("Today attendance:", results);
            var total = results.length;
            if (total > 0) {
                $(".TodayAtendanceList").empty();
                $.each(results, function (index, item) {
                    console.log(item.value);
                    var listItem = $("<li>").text(item.key + ": " + item.value);

                    var student = item.value.student;
                    var date = item.value.date;
                    var name = item.value.name + " (" + student + ")";
                    var std_class = item.value.class;


                    var listItem = $("<li>").addClass("list-group-item");
                    var rowDiv = $("<div>").addClass("row align-items-center");
                    var colDiv = $("<div>").addClass("col align-self-center pr-0");
                    var nameHeading = $("<h6>").addClass("font-weight-normal mb-1").text(name);
                    var dateParagraph = $("<p>").addClass("small text-secondary").text(date + " | " + std_class);

                    colDiv.append(nameHeading, dateParagraph);
                    rowDiv.append(colDiv);
                    listItem.append(rowDiv);



                    $(".TodayAtendanceList").append(listItem);



                });
            } else {
                $(".first_load").html("No attendance yet for today");
            }
        };

        transaction.onerror = function (event) {
            console.error("Error searching for students: " + event.target.errorCode);
        };
        studentsObjectStore.openCursor().onsuccess = function (event) {
            var cursor = event.target.result;
            if (cursor) {
                var currentDate = new Date();
                var day = String(currentDate.getDate()).padStart(2, '0');
                var month = String(currentDate.getMonth() + 1).padStart(2, '0');
                var year = String(currentDate.getFullYear()).slice(-2); // Extract the last 2 digits of the year
                var ymd = year + month + day;

                var studentData = cursor.value;
                // Check if the student matches the criteria
                if (studentData.value.ymd === ymd) {
                    results.push(studentData);
                }
                cursor.continue();
            }
        };
    }
    setTimeout(() => {
        TodayAttendance();
    }, 2000);
    // Upload data
    function handleCsvUpload() {
        var csvFileInput = document.getElementById("csvFileInput");
        var file = csvFileInput.files[0];

        if (file) {
            var reader = new FileReader();

            reader.onload = function (event) {
                var csvData = event.target.result;
                var csvRows = csvData.split("\n");
                var sn = 0;
                for (var i = 1; i < csvRows.length; i++) {
                    var csvRow = csvRows[i].trim();
                    if (csvRow) {
                        var csvColumns = csvRow.split(",");
                        if (csvColumns.length >= 4) { // Check if there are at least 4 columns
                            var studentId = csvColumns[1].trim();
                            var studentData = { 'fname': csvColumns[2].trim(), 'lname': csvColumns[3].trim(), 'class': csvColumns[4].trim() };
                            insert1(studentId, studentData);
                            sn++;
                        } else {
                            alert("Invalid CSV row: " + csvRow);
                        }
                    }
                }
                alert("CSV data uploaded and " + sn + " data stored in the database.");
            };

            reader.readAsText(file);
        } else {
            alert("No file selected.");
        }
    }
    // Bind the upload button click event
    $("#uploadButton").click(function () {
        handleCsvUpload();
    });


    // Add student Manually
    $("#AddSTD").click(function () {
        var student = $("#add_reg").val().trim();
        var fname = $("#add_fname").val().trim();
        var lname = $("#add_lname").val().trim();
        var std_class = $("#add_class").val().trim();
        if (student == "" || fname == "" || lname == "" || std_class == "") {
            alert("All form field required")
            return;
        } else {
            var transaction = db.transaction(["students"], "readwrite");
            var objectStore = transaction.objectStore("students");

            // Prepare the data object to be inserted
            var data = { 'fname': fname, 'lname': lname, 'class': std_class };
            var data2 = { id: student, value: data };

            // Perform the insertion
            var request = objectStore.put(data2);

            request.onsuccess = function (event) {
                alert(student + " added successfully.");
            };

            request.onerror = function (event) {
                alert("Error inserting data: " + event.target.errorCode);
            };
        }

    });

    function isOnline() {
        // Create an image element and attempt to load a known image URL
        // var img = new Image();
        // img.src = "https://homaj.dvcsss.com.ng/img/logo.png"; // Replace with a known image URL

        // img.onload = function () {
        //     return true;
        // };

        // img.onerror = function () {
        //     return false;
        // };


        if (navigator.onLine) {
            return true;
        } else {
            return false;
        }
    }

    // Update attendance list online
    function UpdateServer() {
        var transaction = db.transaction(["attendance"], "readonly");
        var studentsObjectStore = transaction.objectStore("attendance");
        var results = [];
        transaction.oncomplete = function (event) {
            // Handle the results array containing matching students
            console.log("Updating data:", results);
            var total = results.length;
            $("#UpdateOnline").html("Updating " + total + " total files...");
            if (total > 0) {
                var data = JSON.stringify(results);
                var formData = "sch=HMJ&hash=1234321232121&key=UpdateAttendance&data=" + data;
                // var url = "http://localhost/secondary/homaj/class2.php/";
                var url = "https://homaj.dvcsss.com.ng/class2.php/";
                $.post(url, formData, function (response) {
                    console.log(response);
                    var result = JSON.parse(response);
                    var status = result.status;
                    var message = result.message;
                    alert(status + ": " + message);
                    $("#UpdateOnline").html("Upload Attendance online");
                    $("#UpdateOnline").attr("disabled", false);
                })
            } else {
                alert("No new attendance to update");
                $("#UpdateOnline").html("Upload Attendance online");
                $("#UpdateOnline").attr("disabled", false);
            }
        };

        transaction.onerror = function (event) {
            alert("Error occured while updating: " + event.target.errorCode);
            $("#UpdateOnline").html("Upload Attendance online");
            $("#UpdateOnline").attr("disabled", false);
        };
        studentsObjectStore.openCursor().onsuccess = function (event) {
            var cursor = event.target.result;
            if (cursor) {
                var studentData = cursor.value.value;
                results.push(studentData);
                cursor.continue();
            }
        };
    }
    // Add student Manually
    $("#UpdateOnline").click(function () {
        $("#UpdateOnline").attr("disabled", true);
        $("#UpdateOnline").html("Checking internet connection...");
        if (isOnline()) {
            $("#UpdateOnline").html("Updating...");
            UpdateServer();
        } else {
            alert("Internet access required.");
            $("#UpdateOnline").html("Upload Attendance online");
            $("#UpdateOnline").attr("disabled", false);
        }

    });






});
