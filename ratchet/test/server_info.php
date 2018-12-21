<?php

class remote_cmd{
    public static function getRemoteServers(){
        $servers = [
            ["server_ip"=>"172.16.79.20",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.35",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.33",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.19",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.31",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.29",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.30",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.26",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.34",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.27",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.36",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.23",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.28",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.37",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.38",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.32",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.21",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.25",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.17",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.15",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.22",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.24",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.14",	"server_pwd"=>"Caicaile@1818c"],
            
            ["server_ip"=>"172.16.216.145",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.216.144",	"server_pwd"=>"Caicaile@86d75"],
            ["server_ip"=>"172.16.141.94",	"server_pwd"=>"Caicaile@12016"],
            ["server_ip"=>"172.16.141.92",	"server_pwd"=>"Caicaile@ba68f"],
            ["server_ip"=>"172.16.141.93",	"server_pwd"=>"Caicaile@f531e"],
            ["server_ip"=>"172.16.141.107",	"server_pwd"=>"Caicaile@39908"],
            ["server_ip"=>"172.16.141.106",	"server_pwd"=>"Caicaile@2833c"],
            ["server_ip"=>"172.16.141.105",	"server_pwd"=>"Caicaile@73511"],
            ["server_ip"=>"172.16.141.103",	"server_pwd"=>"Caicaile@0e8d0"],
            ["server_ip"=>"172.16.141.101",	"server_pwd"=>"Caicaile@6a107"],
            ["server_ip"=>"172.16.141.100",	"server_pwd"=>"Caicaile@1818c"],
            
            ["server_ip"=>"172.16.141.108",	"server_pwd"=>"Caicaile@22c76"],
            ["server_ip"=>"172.16.141.104",	"server_pwd"=>"Caicaile@e83d8"],
            ["server_ip"=>"172.16.141.98",	"server_pwd"=>"Caicaile@f4a75"],
            ["server_ip"=>"172.16.141.102",	"server_pwd"=>"Caicaile@9ca9c"],
            ["server_ip"=>"172.16.141.99",	"server_pwd"=>"Caicaile@947e5"],
            ["server_ip"=>"172.16.141.110",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.111",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.112",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.113",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.114",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.115",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.116",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.117",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.119",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.120",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.121",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.122",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.123",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.124",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.125",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.126",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.127",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.128",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.129",	"server_pwd"=>"Caicaile@3a9dc"],
            ["server_ip"=>"172.16.141.130",	"server_pwd"=>"Caicaile@3a9dc"],
        ];
        $servers_new = [
            ["server_ip"=>"172.16.79.14",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.15",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.17",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.19",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.20",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.21",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.22",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.23",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.24",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.25",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.26",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.27",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.28",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.29",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.30",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.31",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.32",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.33",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.34",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.35",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.36",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.37",	"server_pwd"=>"Caicaile@1818c"],
            ["server_ip"=>"172.16.79.38",	"server_pwd"=>"Caicaile@1818c"],
            ];
		$servers_new = [
		["server_ip"=>"172.16.79.18",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.16",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.35",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.33",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.19",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.31",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.29",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.30",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.26",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.34",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.27",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.36",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.23",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.28",	"server_pwd"=>"Caicaile@1818c"],
["server_ip"=>"172.16.79.37",	"server_pwd"=>"Caicaile@1818c"],
		];
        
        return $servers_new;
    }
    public static function getServerInfo($server_ip){
        $servers = self::getRemoteServers();
        for ($i = 0; $i < count($servers); $i++){
            if ($servers[$i]["server_ip"] == $server_ip){
                return $servers[$i];
            }
        }
        return null;
    }
    
    public static function execRemoteCmdAllServer($cmd){
        $servers = self::getRemoteServers();
        for ($i = 0; $i < count($servers); $i++){
            $server_ip = $servers[$i]["server_ip"];
            $server_pwd = $servers[$i]["server_pwd"];
            $result = self::execRemoteCmd($cmd, $server_ip, $server_pwd);
            echo "$server_ip  $cmd :".PHP_EOL;
            echo $result.PHP_EOL;
            echo "++++++++++++++++++++++++++++++++++++++++++";
        }
    }
    public static function getExpectFileName(){
        $file_name = sprintf("/usr/local/web/guess/ratchet/test/cmd_files/expect_%d_%d.sh", time(), rand(1000,9999));
        return $file_name;
    }
    public static function execRemoteCmd($cmd, $remote_server, $server_pwd){
        $exptect_cmd = <<<EOT
/usr/bin/expect <<-EOF
set time 10
spawn ssh -l root $remote_server
expect {
        "passphrase"
        {
                send "$server_pwd\\n";
				exp_continue;
        }
        "password"
        {
                send "$server_pwd\\n";
				exp_continue;
        }
        "yes/no"
        {
                send "yes\\n";
                exp_continue;
        }
        "root@"
        {
                send "$cmd\\n";
                expect "root@" {
                    send "exit\\n"
                }
        }
}
expect eof
EOF
\n
EOT;
        $file_name = self::getExpectFileName();
        file_put_contents($file_name, $exptect_cmd);
        exec ( "/bin/bash $file_name", $cmd_output);
        //print_r($cmd_output);
        $result = [];
        $passed_header = false;
        for ($i = 0; $i < count($cmd_output); $i++){
            $line = $cmd_output[$i];
            if (!$passed_header && preg_match('/\[root/', $line)){
                $passed_header = true;
                continue;
            }
            if (!$passed_header){
                continue;
            }
            if (preg_match('/\[root.*\bexit$/', $line)){
                break;
            }
            $result[] = $line;
        }
        $result = join("\n", $result);
        return $result;
    }
}
$remote_cmd = new remote_cmd();

$remote_cmd->execRemoteCmdAllServer("tail /usr/local/nginx/logs/access.log");













