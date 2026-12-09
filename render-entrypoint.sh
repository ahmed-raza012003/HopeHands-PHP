#!/bin/bash
set -e
mkdir -p /run/mysqld /var/lib/mysql
chown -R mysql:mysql /run/mysqld /var/lib/mysql
if [ ! -d /var/lib/mysql/mysql ]; then mysql_install_db --user=mysql --datadir=/var/lib/mysql > /dev/null; fi
mysqld_safe --user=mysql > /dev/null 2>&1 &
until mysqladmin ping --silent; do sleep 1; done
if ! mysql -e "USE hopehands" 2> /dev/null; then mysql < /opt/hopehands.sql; fi
mysql -e "CREATE USER IF NOT EXISTS 'mysoul'@'localhost' IDENTIFIED BY 'mysoul'; CREATE USER IF NOT EXISTS 'mysoul'@'127.0.0.1' IDENTIFIED BY 'mysoul'; GRANT ALL ON hopehands.* TO 'mysoul'@'localhost'; GRANT ALL ON hopehands.* TO 'mysoul'@'127.0.0.1'; FLUSH PRIVILEGES;"
exec apache2-foreground
