<?php

function myTestFunction(){
    
    return "this is a simple test function from readerstacks.com";
    
}

function pr($data){
    echo "<pre class='printr'><code>";
    print_r($data);
    echo "</code></pre>";
}

function checkLoggedIn(){
    if(!empty(session('email_id'))){
        return true;
    }
}




