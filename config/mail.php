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
    "username" => "sblue-agefred@scsolutions.es",
    "password" => "xsmtpsib-8e2d4d5cae8af269d9f52aff060c23471ebf7f40fe7f6184adc7685fd1ed5420-FkK9s7RT2ANQXdy4",
    "sendmail" => "/usr/sbin/sendmail -bs"
];