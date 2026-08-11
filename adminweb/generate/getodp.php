<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://admin.corona.jatengprov.go.id/api/odp/travel-place/list",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
  CURLOPT_HTTPHEADER => array(
    "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczpcL1wvYWRtaW4uY29yb25hLmphdGVuZ3Byb3YuZ28uaWRcL2FwaVwvbG9naW4iLCJpYXQiOjE1OTM3NDYxNTUsImV4cCI6MTU5NDM1MDk1NSwibmJmIjoxNTkzNzQ2MTU1LCJqdGkiOiJaSFRZN1NvdERIeWRrVkVuIiwic3ViIjo4OCwicHJ2IjoiODdlMGFmMWVmOWZkMTU4MTJmZGVjOTcxNTNhMTRlMGIwNDc1NDZhYSJ9.OOdJgdStUaolM1ygNYwCDkx4UaCbgmm21DOSQxrSy0k",
    "Accept: application/json",
    "Content-Type: application/json"
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;