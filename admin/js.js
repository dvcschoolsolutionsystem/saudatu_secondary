
function Form(action) {
    event.preventDefault();
    var btn = action + "_btn";
    var text = $("#" + action + "_btn").text();
    Loadbtn(btn, text)
    var formData = "key=" + action + "&" + $("#" + action).serialize();
    var link = "../class.php/";
    $.ajax({
        url: link,
        type: 'POST',
        data: formData, // Pass the URL-encoded string directly as the data
        success: function (res) {
            $("#redr_add").val('');
            console.log(res);
            Loadbtn(btn, text, 2)
            var res = JSON.parse(res);
            var status = res.status;
            var message = res.message;
            if (status == "success") {
                var data = res.data;
                var loc = "";
                if (data.hasOwnProperty('location')) {
                    var loc = data.location;
                    if (loc != "") {
                        $("#redr_add").val(loc);
                    }
                }
                if (message != "") {
                    success(message);
                } else {
                    if (loc != "") {
                        location.href = loc;
                    }
                }
                if (action == "Login") {
                    var uid = $("#user_phone").val();
                    var user_password = $("#user_password").val();
                    localStorage.setItem("uid", uid);
                    localStorage.setItem("user_password", user_password);
                }
            } else {
                error_msg(message);
            }
        },
        error: function (xhr, status, error) {
            Loadbtn(btn, text, 2)
            error_msg("Internal error occured!");
            if (status === 'parseerror') {
                console.log('Response is not valid JSON:', xhr.responseText);
            } else {
                console.log('Other error occurred:', error);
            }
        }
    });
}

function Loadbtn(id, text, step = 1) {
    if (step == 1) {
        $("#" + id).attr("disabled", true)
        $("#" + id).html("Processing...")
    } else {
        $("#" + id).attr("disabled", false)
        $("#" + id).html(text)
    }
}
function Copy(id) {

    /* Copy text into clipboard */
    var text = $("#" + id).text()
    navigator.clipboard.writeText(text);
    success("Copied to clipboard!");
}

function Back() {
    window.history.go(-1);
}

function success(msg, title = 'Success!') {
    Swal.fire({
        icon: 'success',
        title: title,
        text: msg,
        allowOutsideClick: false,
    }).then((result) => {
        if (result.isConfirmed) {
            var loc = $("#redr_add").val();
            if (loc != "") {
                if (loc == "reload") {
                    location.reload();
                } else {
                    location.href = loc;
                }
            }
        }
    });
}
function error_msg(msg, title = 'Failed!') {
    Swal.fire({
        icon: 'error',
        title: title,
        text: msg,
        allowOutsideClick: false,
    }).then((result) => {
        if (result.isConfirmed) {
            var loc = $("#redr_add").val();
            if (loc != "") {
                if (loc == "reload") {
                    location.reload();
                } else {
                    location.href = loc;
                }
            }
        }
    });
}
function error(msg, title = 'Failed!') {
    Swal.fire({
        icon: 'error',
        title: title,
        text: msg,
    }).then((result) => {
        if (result.isConfirmed) {
            var loc = $("#redr_add").val();
            if (loc != "") {
                if (loc == "reload") {
                    location.reload();
                } else {
                    location.href = loc;
                }
            }
        }
    });
}