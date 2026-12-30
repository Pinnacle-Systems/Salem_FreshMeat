 execute one by one to start server
 
 
 $ext = "$(Split-Path (Get-Command php).Source)\ext"

 php -d extension_dir="$ext" -d extension=mysqli -d extension=curl -d extension=openssl -d extension=mbstring -S localhost:8000