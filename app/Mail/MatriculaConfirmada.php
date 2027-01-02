<?php

namespace App\Mail;

use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MatriculaConfirmada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Aluno $aluno,
        public Turma $turma,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Matrícula confirmada');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.matricula-confirmada');
    }
}