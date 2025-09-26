<?php

$sites = file_get_contents("import.csv");
$sites = explode("\n", $sites);

print_r($sites);

foreach($sites as $site) {
    echo $site;
    echo("...");

       $dnsn = dns_get_record($site,DNS_A+DNS_MX+DNS_NS+DNS_PTR+DNS_CNAME+DNS_SOA);

       print_r($dnsn);

       $save[] = $dnsn;

       file_put_contents("export.json", json_encode($save));
}