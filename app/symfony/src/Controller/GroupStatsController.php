<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

class GroupStatsController extends AbstractController
{
    /*   public function groupStats(ChartBuilderInterface $chartBuilder): Response
      {
          // Création du graphique de croissance des membres
          $membershipChart = $chartBuilder->createChart(Chart::TYPE_LINE);
          $membershipChart->setData([
              'labels' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
              'datasets' => [
                  [
                      'label' => 'Croissance des membres',
                      'data' => [30, 35, 45, 48, 52, 55],
                      'borderColor' => 'rgb(79, 70, 229)',
                      'tension' => 0.4,
                      'fill' => true,
                      'backgroundColor' => 'rgba(79, 70, 229, 0.1)',
                  ],
              ],
          ]);
          $membershipChart->setOptions([
              'responsive' => true,
              'plugins' => [
                  'legend' => [
                      'position' => 'bottom',
                  ],
              ],
          ]);

          // Création du graphique de répartition H/F
          $genderChart = $chartBuilder->createChart(Chart::TYPE_DOUGHNUT);
          $genderChart->setData([
              'labels' => ['Hommes', 'Femmes'],
              'datasets' => [
                  [
                      'data' => [45, 55],
                      'backgroundColor' => [
                          'rgba(79, 70, 229, 0.8)',
                          'rgba(236, 72, 153, 0.8)',
                      ],
                  ],
              ],
          ]);
          $genderChart->setOptions([
              'responsive' => true,
              'plugins' => [
                  'legend' => [
                      'position' => 'bottom',
                  ],
              ],
          ]);

          return $this->render('middle/group-member-list/_group_stats_tab.html.twig', [
              'membershipChart' => $membershipChart,
              'genderChart' => $genderChart,
              'totalMembers' => 110, // Données statiques pour le moment
              'activeMembers' => 60,
              'newMembers' => 17,
              'genderRatio' => 50,
          ]);
      } */
}
