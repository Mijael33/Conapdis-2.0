<table class="es-content" align="center" cellspacing="0" cellpadding="0" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%">
    <tr style="border-collapse:collapse">
        <td align="center" style="padding:0;Margin:0">
            <table class="es-content-body" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#FFFFFF;border-top:1px solid transparent;border-right:1px solid transparent;border-left:1px solid transparent;width:600px;border-bottom:1px solid transparent" align="center" cellspacing="0" cellpadding="0" bgcolor="#ffffff">
                <tr style="border-collapse:collapse">
                    <td align="left" style="Margin:0;padding-top:20px;padding-bottom:40px;padding-left:40px;padding-right:40px">
                        <table width="100%" cellspacing="0" cellpadding="0" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                            <tr style="border-collapse:collapse">
                                <td align="left" style="padding:0;Margin:0;width:518px">
                                    <table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                        <tr style="border-collapse:collapse">
                                            <td class="es-m-txt-c" align="center" style="padding:0;Margin:0">
                                                <h2 style="Margin:0;line-height:29px;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-size:24px;font-style:normal;font-weight:normal;color:#333333">
                                                    {{ $title }}
                                                </h2>
                                            </td>
                                        </tr>
                                        <tr style="border-collapse:collapse">
                                            <td class="es-m-txt-c" align="center" style="padding:0;Margin:0;padding-top:15px">
                                                <h5>

                                                </h5>
                                                <p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;line-height:21px;color:#333333;font-size:14px">
                                                    {{ $description }}
                                                </p>
                                                <br><br>
                                            
                                                <table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px">
                                                        <tr style="font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:normal;font-size:14px;">
                                                            <th style="padding:0;Margin:0;padding-top:15px; border:1px">Id</th>
                                                            <th style="padding:0;Margin:0;padding-top:15px; border:1px">Documento Requerido</th>
                                                            <th style="padding:0;Margin:0;padding-top:15px; border:1px">Status</th>
                                                        </tr>
                                                        @foreach($documentBuss as $doc)
                                                            <tr style="border-collapse:collapse">
                                                                <td class="es-m-txt-c" align="center" style="padding:0;Margin:0">
                                                                    <p style="Margin:0;line-height:29px;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-size:24px;font-style:normal;font-weight:normal;color:#333333">
                                                                        {{ $doc->id }}
                                                                    </p>
                                                                </td>
                                                                <td class="es-m-txt-c" align="center" style="padding:0;Margin:0">
                                                                    <p style="Margin:0;line-height:29px;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-size:24px;font-style:normal;font-weight:normal;color:#333333">
                                                                        {{ $doc->document_requirement->title }}
                                                                    </p>
                                                                </td>
                                                                <td class="es-m-txt-c" align="center" style="padding:0;Margin:0">
                                                                    <p style="Margin:0;line-height:29px;mso-line-height-rule:exactly;font-family:arial, 'helvetica neue', helvetica, sans-serif;font-weight:normal;font-size:14px;font-style:normal;color:#333333">
                                                                        
                                                                    @if($doc->status == 'approved')    
                                                                        APROBADO
                                                                    @endif

                                                                    @if($doc->status == 'refused')    
                                                                        RECHAZADO
                                                                    @endif
                                                                    </p>
                                                                </td>
                                                            </tr>  
                                                        @endforeach
                                                    </table>
                                               
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>