<?php

namespace App\Repository;

use App\Entity\CountAttendance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CountAttendance>
 */
class CountAttendanceRepository extends ServiceEntityRepository
{
    public const ALIAS = 'count_attendance';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CountAttendance::class);
    }
}
