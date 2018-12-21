#!/bin/bash
cd /home/caicaile/tmp_gold_data
date_dir=`date +%Y%m%d`
mkdir $date_dir
cd $date_dir

for i in `seq 0 9`; do
  mysql -N -ugameuser -p'gameuser@#!@%qa5' -h rm-bp10qc36o3cloovi4.mysql.rds.aliyuncs.com db_game -A -e "select gold,user_id from t_user_account0${i}" >0${i}_gold.txt
done
