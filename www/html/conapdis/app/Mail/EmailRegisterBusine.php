<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailRegisterBusine extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $email;
    public $title;
    public $type;
    public $description;
    public $body;
    public $busine_status;
    public $busine;
    public $document_requeriments;

    public function __construct($data)
    {
        
                $this->email                    =    $data["email"];                
                $this->title                    =    $data["title"];                 
                $this->type                     =    $data["type"];                  
                $this->description              =    $data["description"];          
                $this->body                     =    $data["body"];         
                $this->busine_status            =    $data["busine_status"];         
                $this->busine                   =    $data["busine"];                
                $this->document_requeriments    =    $data["document_requeriments"];
       
    }

   

    public function build()
    {
        return $this->markdown('emails.users.busine');
    }
}
