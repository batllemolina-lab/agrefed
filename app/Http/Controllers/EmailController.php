<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Project;
use App\Proposal;
use App\Supplier;
use Ramsey\Uuid\Uuid;

class EmailController extends Controller
{
    public function sendEmail($code)
    {

        $project = Project::where('codigo', $code)->first();

        $suppliers = Proposal::select('supplier_id')->where('project_id', $project->project_id)->groupBy('supplier_id')->get();

        foreach ($suppliers as $supplier)
        {


            Proposal::where('supplier_id', $supplier->supplier_id)
                ->where('project_id', $project->project_id)
                ->update(['sended_at' => now()]);

            $supplier_mail = Supplier::select('contact_email', 'name', 'code')->where('id', $supplier->supplier_id)->first();

            if ($supplier_mail) {
                $data = [
                    'subject' => 'Solicitud de propuesta de presupuesto',
                    'supplier_name' => $supplier_mail->name,
                    'email' => $supplier_mail->contact_email,
                    'project_name' => $project->project_name,
                    'offer_expiration_date' => $project->offer_expiration_date,
                    'codigo' => $supplier_mail->code . '_' . $project->codigo
                ];
            
                Mail::send('emails/email-template', $data, function ($message) use ($data)
                {
                    $message->to($data['email'])
                            ->subject($data['subject']);
                });
            }
        }

        

        return redirect()->route('projects.gestion_proyecto_partidas_tree', $project->codigo);
    }
}
