 execute one by one to start server
 
 
 $ext = "$(Split-Path (Get-Command php).Source)\ext"

 php -d extension_dir="$ext" -d extension=mysqli -d extension=curl -d extension=openssl -d extension=mbstring -S localhost:8000



 //Password Updation

 1. Go to the project folder:
 cd /d E:\Pinnacle\salefreshmeat\Salem_FreshMeat

2. Generate the encoded password
php -r "include 'admin/managers/utils/security_utils.php'; echo encodeDatabaseData($argv[1]);" "YourNewPassword"

3.Update Passwrod
UPDATE admin_master
SET ADMIN_PASSWORD = 'PASTE_ENCODED_VALUE'
WHERE ADMIN_EMAIL = 'your-admin-email';