
php artisan tinker
$p = new App\Models\Project;
$p->title = 'todo app';
$p->description = 'a simple todo app built with Laravel';
$p->save();

App\Models\Project::all()

php artisan make:controller Admin/ProjectController --resource --model=Project

php artisan route:list