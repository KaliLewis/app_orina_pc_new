<!DOCTYPE html>
<html lang="en">
<body style="margin:0;background:#f5f7fb;color:#1e293b;font-family:Arial,sans-serif">
    <div style="max-width:720px;margin:0 auto;padding:32px 16px">
        <div style="background:#0f2486;padding:24px;color:#fff">
            <h1 style="margin:0;font-size:24px">New {{ $submission['practice'] === 'privacy' ? 'Privacy & Compliance' : 'Immigration' }} consultation request</h1>
        </div>
        <div style="background:#fff;padding:28px;border:1px solid #e2e8f0">
            <table style="width:100%;border-collapse:collapse">
                @foreach ([
                    'Name' => 'name', 'Email' => 'email', 'Telephone' => 'telephone', 'Company' => 'company',
                    'Job title' => 'job_title', 'Website' => 'website', 'Industry' => 'industry',
                    'Number of employees' => 'employee_count', 'States/countries of operation' => 'operating_regions',
                    'Personal or regulated information handled' => 'data_types', 'Preferred plan' => 'preferred_plan',
                    'Desired start date' => 'desired_start_date',
                ] as $label => $key)
                    @if (! empty($submission[$key]))
                        <tr><th style="padding:9px;text-align:left;vertical-align:top;border-bottom:1px solid #e2e8f0">{{ $label }}</th><td style="padding:9px;border-bottom:1px solid #e2e8f0">{{ $submission[$key] }}</td></tr>
                    @endif
                @endforeach
                <tr><th style="padding:9px;text-align:left;vertical-align:top">Active incident, investigation, or deadline</th><td style="padding:9px">{{ $submission['active_matter'] ? 'Yes' : 'No' }}</td></tr>
            </table>

            <h2 style="margin:28px 0 10px;font-size:18px;color:#0f2486">General matter summary</h2>
            <div style="line-height:1.65">{!! $submission['matter_summary'] !!}</div>

            <p style="margin-top:28px;padding:14px;background:#fbfaf6;border:1px solid #ead4a9;font-size:12px;line-height:1.6">This message originated from the staging website consultation form. Treat it as confidential intake data and follow the firm’s conflict-review and engagement procedures.</p>
        </div>
    </div>
</body>
</html>
