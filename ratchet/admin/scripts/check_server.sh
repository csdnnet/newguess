tail -1000 /usr/local/nginx/logs/access.log |awk '{print $9}'|sort|uniq -c|sort -g -r

