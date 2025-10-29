<x-base-layout>

    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        
        <!-- <div class="col-md-6 col-lg-6 col-xl-6 col-xxl-3 mb-md-5 mb-xl-10"> -->
            @can('isAdmin')
            {{ theme()->getView('partials/widgets/cards/_widget-20',['issue_count'=>$issue_count,'status_count'=>$status_count,'closed'=>$closed,'percent'=>$percent,'priorityCount'=>$priorityCount]) }}  
            @endcan
            @cannot('isAdmin')
                {{ theme()->getView('partials/widgets/cards/_widget-17',['devIssueCount'=>$devIssueCount,'devClosedIssueCount'=>$devClosedIssueCount,'devPending'=>$devPending,'devpercent'=>$devpercent]) }}  
            @endcannot
        <!-- </div> -->
    </div>
</x-base-layout>
