<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\models\barber;
use App\models\service;
class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
    //    $newUser = new User();
    //      $newUser->name = 'jawad User';
    //         $newUser->email = 'jawad user @gmail.com';
    //         $newUser->password = bcrypt('password');
    //         $newUser->save();   
    //         $this->info('Test user created successfully.');
       
    
    
    //  $newBarber = new barber();
    //      $newBarber->id = 1;
    //          $newBarber->name = 'Ahmad Barber';
    //              $newBarber->email ='ahmad barber @gmail.com';
    //              $newBarber->password = bcrypt('password');
    //              $newBarber->save();   
    //              $this->info('Test barber created successfully.');
   
   
   
                $service = new Service();
    $service->barber_id = 1; // barber with ID 1 must exist
    $service->name = 'Haircut 4';
    $service->price = 30.00;
    $service->duration = 60; // duration in minutes
    $service->save();

    // $this->info('Service created successfully for barber ID 1.');
        // $newuser = user::create([
        //     'name' => 'ali User',
        //     'email' => 'ali user @gmail.com',
        //     'password' => bcrypt('password'),
        // ]);
        // $this->info('Test user created successfully.');
    }
}