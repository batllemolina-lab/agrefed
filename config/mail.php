<?php
// return [
//     "driver" => "smtp",
//     "host" => "smtp.mailtrap.io",
//     "port" => 2525,
//     "from" => [
//         'address' => 'noreply@gmail.com',
//         'name' => 'Tu Aplicación'
//     ],
//     "username" => "a889558db971b8",
//     "password" => "04d48a82fc96d0",
// ];

return [
    "driver" => "smtp",
    "host" => "smtp-relay.sendinblue.com",
    "port" => 587,
    "from" => array(
        "address" => "no-reply@agefred.gestionproyectos.online",
        "name" => "Agefred"
    ),
    "username" => "a0920f001@smtp-brevo.com",
    "password" => "xsmtpsib-a39fc5606e2f87bb7922dba2897c5eb59d5c75d9ae0f5cabe05aaea44cd94713-VPZetSGeZvkf6vcL",
    "sendmail" => "/usr/sbin/sendmail -bs"
];