<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionTransaction;

class DashboardController extends Controller
{

public function index()
{
    $user = auth()->user();

    /**
     * =========================================
     * BASE CAMPAIGN QUERY
     * =========================================
     */
    $campaignQuery = DB::table('survey_campaigns');

    if ($user->group_id != 1) {
        $campaignQuery->where('enterprise_id', $user->enterprise_id);
    }

    /**
     * =========================================
     * STATS
     * =========================================
     */
    $totalCampaigns = (clone $campaignQuery)->count();
    $totalRecipients = (clone $campaignQuery)->sum('total_recipients');
    $totalCompleted = (clone $campaignQuery)->sum('completed_count');

    $responseRate = $totalRecipients > 0
        ? round(($totalCompleted / $totalRecipients) * 100)
        : 0;

    /**
     * =========================================
     * RECENT CAMPAIGNS
     * =========================================
     */
    $recentCampaigns = (clone $campaignQuery)
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();

    /**
     * =========================================
     * CHART DATA (LAST 7 DAYS)
     * =========================================
     */
    $trendData = DB::table('survey_campaigns')
        ->selectRaw('DATE(created_at) as date, SUM(completed_count) as completed')
        ->when($user->group_id != 1, function ($q) use ($user) {
            $q->where('enterprise_id', $user->enterprise_id);
        })
        ->groupBy('date')
        ->orderBy('date')
        ->limit(7)
        ->get();

    /**
     * =========================================
     * ALERTS
     * =========================================
     */
    $alerts = [];

    if ($responseRate < 30) {
        $alerts[] = "?? Low response rate detected ({$responseRate}%)";
    }

    if ($totalCompleted >= $totalRecipients && $totalRecipients > 0) {
        $alerts[] = "? All campaigns completed!";
    }

    /**
     * =========================================
     * ENTERPRISE VIEW (ADMIN ONLY)
     * =========================================
     */
    $enterprises = [];

    if ($user->group_id == 1) {
        $enterprises = DB::table('enterprises')
            ->select('id', 'name')
            ->get()
            ->map(function ($e) {

                $campaigns = DB::table('survey_campaigns')
                    ->where('enterprise_id', $e->id)
                    ->get();

                return [
                    'name' => $e->name,
                    'campaigns' => $campaigns
                ];
            });
    }

    /**
     * =========================================
     * BILLING / SUBSCRIPTION STATS (NEW)
     * =========================================
     */
  $planStats = [];
$planLabels = [];
$planSubscriptions = [];
$planRevenue = [];

if ($user->group_id == 1) {

    $plans = DB::table('subscription_plans')->get();

    foreach ($plans as $plan) {

        $subscriptions = DB::table('enterprise_subscriptions')
            ->where('subscription_plan_id', $plan->id)
            ->count();

        $revenue = DB::table('subscription_transactions')
            ->where('subscription_plan_id', $plan->id)
            ->where('status', 'successful')
            ->sum('amount');

        $planLabels[] = $plan->name;
        $planSubscriptions[] = $subscriptions;
        $planRevenue[] = $revenue;

        $planStats[] = [
            'plan' => $plan->name,
            'subscriptions' => $subscriptions,
            'revenue' => $revenue,
        ];
    }
}

    /**
     * =========================================
     * RETURN VIEW
     * =========================================
     */
return view('dashboard', compact(
    'totalCampaigns',
    'totalRecipients',
    'totalCompleted',
    'responseRate',
    'recentCampaigns',
    'trendData',
    'alerts',
    'enterprises',
    'planStats',
    'planLabels',
    'planSubscriptions',
    'planRevenue'
));
}

}