#!/bin/bash
cd /usr/local/web/
find . -name ".htaccess" -exec rm {} \;
find . -name ".gitignore" -exec rm {} \;
find . -name "test.php" -exec rm {} \;
find . -name ".svn" -exec rm -rf {} \;
