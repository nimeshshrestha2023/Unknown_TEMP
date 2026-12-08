<?php 
// reading the entire files using file_get_contents()
$contents = file_get_contents("file.txt");
echo $contents;

// reading the entire file using fread();
$file = fopen("file.txt","r");
$contents = fread($file,filesize("file.txt"));
echo $contents;


// reading the file line by line using fgets();
$file = fopen("file.txt","r");
if($file){
    while(($line = fgets($file)) != false){
        echo $line."<br>";
    }
}

fclose($file);


// writing to the file using file_put_contents()
file_put_contents("file.txt","Hello");

// writing to the file using fwrite()
$file = fopen("file.txt","w");
if($file){
    $text = "Hello world";
    fwrite($file,$text);
    echo "File is deleted: ";
}else{
    echo "File does not exists: ";
}
?>

Route::get('/students',function(){
    return "Display data";
});

Route::post('/students',function(){
    return "Store data";
});

Route::put('/students/{data}',function($data){
    return "Update students";
});

Route::delete('/students/{data}',function($data)){
    return "delete data";
}

Route::get('/students/{data}',function($data)){
    return "Student id".$id;
}

php artisan make:controller StudentController

namespace App\Http\Controllers;
class StudentController extends controller{
    public function index(){
        return "Std list";
    }
}

-> routes\web.php 
use App\Http\Controller\StudentController;
Route::get('/students',[StudentController::class,'index']);

1. php artisan serve -> runs the developement server 
2. php artisan make:model student -> create the model 
3. php artisan make:view viewname
4. php artisan make:controller StudentController 
5. php artisan migrate:rollback 
6. php artisan migrate - > 