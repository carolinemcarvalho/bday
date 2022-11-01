<?php

namespace App\Mail;

use App\Models\Template;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMailAniversariantes extends Mailable
{
    use Queueable, SerializesModels;

    /**
    * The template instance.
    *
    * @var \App\Models\Template
    */
    private $template;
    
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Template $template)
    {
        $this->template = $template;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.index')
            ->subject($this->template->assunto)
            ->with(['template' => $this->template]);
    }
}
