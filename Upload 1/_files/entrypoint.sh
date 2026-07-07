#!/bin/sh
FLAG=${FLAG:-CTFTraining{test_flag}}
echo "$FLAG" > /flag.txt
chmod 644 /flag.txt

unset FLAG
export FLAG=not_flag

exec apache2-foreground
