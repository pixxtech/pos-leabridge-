<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Settings;
use App\Models\PosCustomers;
use Mail;

class SendBulkEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $details;
    public $timeout = 7200; // 2 hours

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    public function handle()
    {
        //$data = PosCustomers::all();
        $input['subject'] = $this->details->subject;
        $input['mail_message'] = $this->details->message;

        if($this->details->send_to_individual == '1' && !empty($this->details->emails_list)){
            $emails = explode(',', $this->details->emails_list);
            $settings = Settings::web_settings();
            $input['mail_address'] = $settings->admin_mail;
            foreach ($emails as $mail) {
                $input['email'] = trim($mail);
                if(!empty($input['email']) && filter_var($input['email'], FILTER_VALIDATE_EMAIL)){
                    Mail::send('email-templates.newsletter_mail', $input, function($message) use($input, $settings){
                        $message->to($input['email'])->from($input['mail_address'], $settings->web_name)
                            ->subject($input['subject']);
                    });
                }
            }
        }else{

            if($this->details->send_to_subscribers == '1'){
                $users = PosCustomers::get_subscribers($this->details->warehouse_id, true);
            }else{
                $users = PosCustomers::get_subscribers($this->details->warehouse_id, false);
            }
            $settings = Settings::web_settings();
            foreach ($users as $u) {
                $input['email'] = $u->customer_email;
                if(!empty($u->warehouse_name)){
                    $input['warehouse_name'] = $u->warehouse_name;
                }else{
                    $input['warehouse_name'] = $settings->web_name;
                }

                if(!empty($u->warehouse_email)){
                    $input['mail_address'] = $u->warehouse_email;
                }else{
                    $input['mail_address'] = $settings->admin_mail;
                }

                if(!empty($u->warehouse_address)){
                    $input['warehouse_address'] = $u->warehouse_address;
                }

                if(!empty($u->warehouse_phone)){
                    $input['warehouse_phone'] = $u->warehouse_phone;
                }

                if(!empty($input['email']) && filter_var($input['email'], FILTER_VALIDATE_EMAIL)){
                    Mail::send('email-templates.newsletter_mail', $input, function($message) use($input, $settings){
                        $message->to($input['email'])->from($input['mail_address'], $input['warehouse_name'])
                            ->subject($input['subject']);
                    });
                }
            }
        }

    }
}
