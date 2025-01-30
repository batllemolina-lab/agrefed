<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Project;
use App\Proposal;
use App\Supplier;

class EmailController extends Controller
{
    public function sendEmail($code)
    {
        $project = Project::where('codigo', $code)->first();
    
        $copyEmails = $project->copy_emails;
        $validCopyEmails = [];
    
        if ($copyEmails) {
            $emails = explode(';', $copyEmails);
            foreach ($emails as $email) {
                if (filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                    $validCopyEmails[] = trim($email);
                }
            }
        }
    
        $suppliers = Proposal::select('supplier_id')->where('project_id', $project->project_id)->groupBy('supplier_id')->get();
    
        $firstSupplier = true;
    
        foreach ($suppliers as $supplier) {
            Proposal::where('supplier_id', $supplier->supplier_id)
                ->where('project_id', $project->project_id)
                ->update(['sended_at' => now()]);
        
            $supplier_mail = Supplier::select('contact_email', 'name', 'code')->where('id', $supplier->supplier_id)->first();
        
            if ($supplier_mail && !empty($supplier_mail->contact_email)) {
                $supplierEmails = explode(',', $supplier_mail->contact_email);
                $validSupplierEmails = [];

                foreach ($supplierEmails as $email) {
                    if (filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                        $validSupplierEmails[] = trim($email);
                    }
                }
            
                if (!empty($validSupplierEmails)) {
                    $data = [
                        'subject' => 'Solicitud de propuesta de presupuesto',
                        'supplier_name' => $supplier_mail->name,
                        'email' => implode(',', $validSupplierEmails),
                        'project_name' => $project->project_name,
                        'offer_expiration_date' => $project->offer_expiration_date,
                        'codigo' => $supplier_mail->code . '_' . $project->codigo
                    ];

                    Mail::send('emails/email-template', $data, function ($message) use ($data, $firstSupplier, $validCopyEmails, $validSupplierEmails) {
                        foreach ($validSupplierEmails as $email) {
                            $message->to(trim($email));
                        }

                        $message->subject($data['subject']);
                    
                        if ($firstSupplier && !empty($validCopyEmails)) {
                            foreach ($validCopyEmails as $copyEmail) {
                                $copyData = $data;
                                $copyData['supplier_name'] = '';
                                $message->cc(trim($copyEmail));
                            }
                        
                            $firstSupplier = false;
                        }
                    });
                }
            }
        }
    
        return redirect()->route('projects.gestion_proyecto_partidas_tree', $project->codigo);
    }
}