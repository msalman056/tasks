create the user with role author
and login with that user
create a post
and logout
now login with admin and check the post is created or not
logout and login with user and check the post is created or not
now try to update and delete the post with admin role
now try to update and delete the post with user role

admin@test.com
123456
author@test.com
123456

use role in this files 

1. web.php
2. app\Http\Controllers\Auth\RegisterController.php
3. app\Http\Controllers\Auth\LoginController.php
4. app\Http\Controllers\PostController.php
5. resources\views\posts\index.blade.php
6. resources\views\posts\show.blade.php
