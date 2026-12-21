<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Formulardaten sicher auslesen
  $name = trim(strip_tags($_POST["name"] ?? ""));
  $email = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
  $phone = trim(strip_tags($_POST["telefon"] ?? ""));
  $service = trim(strip_tags($_POST["leistung"] ?? ""));
  $message = trim($_POST["nachricht"] ?? "");

  // Einfacher Header-Injection-Schutz
  $safeName = str_replace(["\r", "\n"], " ", $name);
  $safeEmail = filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : "";

  // Wohin soll die E-Mail gehen?
  $to = "info@ing-idrizi.de";
  $subject = "Neue Projektanfrage von Website: " . ($safeName !== "" ? $safeName : "Unbekannt");

  // E-Mail-Inhalt zusammenbauen
  $email_content  = "Sie haben eine neue Anfrage über das Kontaktformular erhalten:\n\n";
  $email_content .= "Name: " . $safeName . "\n";
  $email_content .= "E-Mail: " . $email . "\n";
  $email_content .= "Telefon: " . $phone . "\n";
  if ($service !== "") {
    $email_content .= "Leistung: " . $service . "\n";
  }
  $email_content .= "\nNachricht:\n" . $message . "\n";

  // Bei IONOS existierende Adresse als Absender
  $headers  = "MIME-Version: 1.0\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
  $headers .= "From: info@ing-idrizi.de\r\n";
  if ($safeEmail !== "") {
    $headers .= "Reply-To: " . $safeEmail . "\r\n";
  }

  // E-Mail über den Server senden
  if (mail($to, $subject, $email_content, $headers)) {
    header("Location: index.php?gesendet=success#kontakt");
    exit();
  }

  header("Location: index.php?gesendet=error#kontakt");
  exit();
}

header("Location: index.php");
exit();
