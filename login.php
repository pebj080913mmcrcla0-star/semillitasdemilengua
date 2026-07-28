<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
 
$secret_key = "MiClaveSuperSeguraDeAlMenos32Caracteres123!";
$issuer = "http://localhost";
$issued_at = time();
$expiration_time = $issued_at + (60 * 60);
 
$conn = new mysqli("localhost", "root", "", "aprende_otomi");
 
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
 
$email = $_POST['email'];
$password = $_POST['password'];
 
// 🔑 Incluye idracha en el SELECT
$stmt = $conn->prepare("SELECT id_usuario, email, id_racha FROM usuario WHERE email = ? AND password = ?");
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();
 
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
 
    $payload = [
        "iss" => $issuer,
        "iat" => $issued_at,
        "exp" => $expiration_time,
        "data" => [
            "id_usuario" => $user['id_usuario'],
            "email" => $user['email']
        ]
    ];
 
    $jwt = JWT::encode($payload, $secret_key, 'HS256');
 
    // Guardar token y datos en sesión
    session_start();
    $_SESSION['jwt']       = $jwt;
    $_SESSION['id_usuario'] = $user['id_usuario'];
    $_SESSION['id_racha']   = $user['id_racha']; // ✅ ahora sí existe
 
    // Redirigir directamente a lecciones.html
    header("Location: lecciones.html");
    exit();
} else {
    echo "<script>alert('Credenciales inválidas'); window.location.href='login.html';</script>";
}
?>

