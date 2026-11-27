<?php
    // 1.session
    session_start();  // bắt đầu session
    $_SESSION['Name'] = "user";

    echo "Session Name: " . $_SESSION['Name'] . "<br>";

    // 2.cookie
    $cookie_name = "user";
    $cookie_value = "Duy Trong";

    setcookie($cookie_name, $cookie_value, time() + 86400, "/");
    if(isset($_COOKIE[$cookie_name])){
        echo "cookie đã tồn tại: " . $_COOKIE[$cookie_name];
    }
    else{
        echo "cookie chưa được thiết lập";
    }