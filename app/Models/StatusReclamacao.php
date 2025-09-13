<?php

namespace App\Enums;

enum StatusReclamacao: string
{
    case ABERTA = 'Aberta';
    case EM_ANDAMENTO = 'Em andamento';
    case RESPONDIDA = 'Respondida';
    case RESOLVIDA = 'Resolvida';
    case FECHADA = 'Fechada';
}
