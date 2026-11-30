<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;
use App\Models\Warehouse;
use App\Models\Workshop;
use Mail; 

class mailController extends Controller
{

    public static function default_emails()
    {
        return array(
            //'armghan3071@gmail.com',
            'accounts@camdencycles.co.uk',
        );
    }

    public function sendMail(Request $req)
    {
        return true;
        if(filter_var($req->email, FILTER_VALIDATE_EMAIL)){
            $data = [
                'name' => $req->name,
                'email' => $req->email,
                'subject' => $req->subject,
                'user_message' => $req->message,
            ];
            // return view('email-templates.template1', $data);
            // die();
            Mail::send('email-templates.template1', $data, function($message) use ($req)
            {
                $settings = Settings::web_settings();
                $message->from($req->email, $settings->web_name);
                $message->to($settings->admin_mail);
                $message->subject($req->subject);
            });

            if(count(Mail::failures()) > 0){
                echo "<div class='alert alert-danger'>Mail Cannot be sent.</div>";
            }else{
                echo "<div class='alert alert-success'>Mail Successfully sent. Our Team will contact you shortly.</div>";
            }
        }else{
            echo "<div class='alert alert-danger'>Kindly Enter a Correct Email Address</div>";
        }
    }

    public static function sendInternalMail($email='', $name='', $subject='', $message, $custom_mail_title='')
    {
        return true;

        $data = [
            'name' => $name,
            'subject' => $subject,
            'user_message' => $message,
            'custom_mail_title' => $custom_mail_title,
        ];
        // return view('email-templates.template1', $data);
        // die();
        $notification_emails = mailController::default_emails();
        Mail::send('email-templates.internal_mail', $data, function($message) use ($notification_emails, $email, $subject, $custom_mail_title)
        {
            $settings = Settings::web_settings();
            $message->subject($subject);

            $message->from($settings->admin_mail, $settings->web_name);
            if(!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)){
                $message->to($email);
            }

            foreach($notification_emails as $em){
                if(!empty($em) && filter_var($em, FILTER_VALIDATE_EMAIL)){
                    $message->to($em);
                }
            }


        });

        if(count(Mail::failures()) > 0){
            //echo "<div class='alert alert-danger'>Mail Cannot be sent.</div>";
        }else{
            //echo "<div class='alert alert-success'>Mail Successfully sent. Our Team will contact you shortly.</div>";
        }
    }

    public function sendRegistrationLink(Request $req)
    {
        return true;
        if(!filter_var($req->email, FILTER_VALIDATE_EMAIL)){
            $result['status'] = 'Error';
            $result['msg'] = 'Please Enter a Valid Email Address';
            return $result;
        }
        if((int) $req->warehouse < 1){
            $result['status'] = 'Error';
            $result['msg'] = 'Kindly Select a Warehouse';
            return $result;
        }

        //return $req->input();
        $warehouse = Warehouse::warehouse_details($req->warehouse);
        if(empty($warehouse)){
            $result['status'] = 'Error';
            $result['msg'] = 'Technical Error: Warehouse Not found';
            return $result;
        }


        $data = [
            'email' => $req->email,
            'subject' => $warehouse['warehouse_name'].' - Registration Link',
            'url' => route('customer.interface').'?warehouse='.$req->warehouse.'&email='.$req->email,
            'base_url' => url("/"),
            'warehouse' => $warehouse,
        ];

        //return view('email-templates.registration_link_template', $data);
        // die();
        Mail::send('email-templates.registration_link_template', $data, function($message) use ($data, $req, $warehouse)
        {
            $settings = Settings::web_settings();
            $message->from($warehouse['warehouse_email'], $warehouse['warehouse_name']);
            $message->to($req->email);
            $message->subject($data['subject']);
        });

        if(count(Mail::failures()) > 0){
            $result['status'] = 'Error';
            $result['msg'] = 'Technical Error: Cannot Send Email';
            return $result;
        }else{
            $result['status'] = 'Success';
            $result['msg'] = 'Email Send to the user';
            return $result;
        }

    }

    public function getEmailTemplate(Request $req){
        $email_data['job_id'] = 10318;
        $email_data['job'] = Workshop::get_job_details_from_id(10318);
        $email_data['workshop'] = Workshop::get_job_product_details_from_id(10318);
        $email_data['warehouse'] = Warehouse::warehouse_details(9);
        $email_data['settings'] = Settings::web_settings();
        $email_data['base_url'] = url("/");
        $cache_data = view('email-templates.service_booking_2', $email_data)->render();
        return $cache_data;
        return true;


        $data = [];
        if((int) $req->warehouse > 0){
            $data['warehouse'] = Warehouse::warehouse_details($req->warehouse);
            if(empty($data['warehouse'])){
                $result['status'] = 'Error';
                $result['msg'] = 'Technical Error: Warehouse Not found';
                return $result;
            }
        }

        $data['base_url'] = url("/");
        if(view()->exists('email-templates.'.$req->template.'_newsletter_template')){
            $result['status'] = 'Success';
            $result['msg'] = 'Template Loaded';
            $result['template_data'] = view('email-templates.'.$req->template.'_newsletter_template', $data)->render();
            return $result;
        }else{
            $result['status'] = 'Error';
            $result['msg'] = 'Technical Error: Template Not Found';
            return $result;
        }


    }

    public static function sendServiceBookMail($email_data)
    {
        $cache_data = view('email-templates.service_booking', $email_data)->render();
        return $cache_data;
        Mail::send('email-templates.service_booking', $email_data, function($message) use ($email_data)
        {
            $settings = Settings::web_settings();
            $message->subject('Booking Confirmation - '.$email_data['warehouse']['warehouse_name']);
            $message->from($email_data['warehouse']['warehouse_email'], $email_data['warehouse']['warehouse_name']);
            $message->to($email_data['customer']['customer_email']);

        });

        if(count(Mail::failures()) > 0){
            return false;
        }else{
            return true;
        }
    }


}
