@component('mail::message')
# Someone Used Your Referral Code!

Hello {{ $notifiable->name }},

Great news! A new user, **{{ $newUserName }}**, has registered with DigitalOnlineProducts using your referral code.

Once they make their first deposit, you will be credited a percentage of their deposit as a reward.

@component('mail::button', ['url' => $dashboardUrl, 'color' => 'primary'])
View Your Dashboard
@endcomponent

Thank you for spreading the word about DigitalOnlineProducts!

Best regards,  
The DigitalOnlineProducts Team

<style>
    .button-primary {
        background: #F26A00 !important;
        border-color: #F26A00 !important;
        color: #FFFFFF !important;
        border-radius: 25px !important;
        padding: 12px 24px !important;
        font-weight: 600 !important;
    }
    .button-primary:hover {
        background: #E55A00 !important;
        border-color: #E55A00 !important;
    }
</style>
@endcomponent