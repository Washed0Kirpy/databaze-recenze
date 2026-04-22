<?php

function posliPotvrzovaciEmail($email, $jmeno, $nazev_hry, $hodnoceni, $text) {
    $subject = "Děkujeme za recenzi";
    $body = "Ahoj $jmeno,\n\nDěkujeme za recenzi hry $nazev_hry.\nHodnocení: $hodnoceni/5\n\n$text";
    $headers = "From: noreply@tvoje-domena.cz\r\nContent-Type: text/plain; charset=UTF-8\r\n";

    @mail($email, $subject, $body, $headers);
}
