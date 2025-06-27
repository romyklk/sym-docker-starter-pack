<?php

namespace App\Message;

/**
 * Message pour déclencher l'archivage des réunions expirées.
 *
 * Ce message est envoyé par le scheduler pour exécuter la tâche d'archivage
 * des réunions dont toutes les disponibilités sont passées.
 */
class ArchiveExpiredMeetingsMessage
{
    // Ce message ne contient pas de données, il sert uniquement de déclencheur
}
