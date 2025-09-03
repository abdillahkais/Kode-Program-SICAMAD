<?php
// Membuat koneksi ke server database MySQL
$conn = mysqli_connect("localhost", "root", "", "sicamad");
function registrasi($data){
    global $conn;
    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $password2 = mysqli_real_escape_string($conn, $data["password2"]);

    $result = mysqli_query($conn, "SELECT username FROM login WHERE username = '$username'");
    if(mysqli_fetch_assoc($result)){
        echo "<script>
                alert('Username sudah terdaftar');
            </script>";
        return false;
    }

    if ($password !== $password2) {
        echo "<script>
                alert('Konfirmasi Password Tidak Sesuai');
            </script>";
        return false;
    }
    
    mysqli_query($conn, "INSERT INTO login VALUES('', '$username', '$password')");
    return mysqli_affected_rows($conn);
}
?>