<table>
    <thead>
        <tr>
            <th colspan="9" rowspan="4" style="text-align:center;vertical-align:center;border:2px solid black;">
                <img src="{{ public_path('images/logo_agefred.png') }}" height="50" class="" alt="Agefred">
            </th>
            <th colspan="13" rowspan="4"
                style="text-align:center;vertical-align:center;border:2px solid black;font-size:16">
                <b>Comparativo de Compras</b>
            </th>
            <th colspan="8" style="text-align:center;vertical-align:center;border-right:2px solid black;">
                <b>Producción</b>
            </th>
        </tr>
        <tr>
            <th colspan="8" rowspan="2" style="text-align:center;vertical-align:center;border:1px solid black;">
                DTM.CC.03</th>

        </tr>
        <tr></tr>
        <tr>
            <th colspan="8" style="text-align:center;vertical-align:center;border:1px solid black;">Fecha aplicacion:
                04/11/2018</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td style="border:0px"><b>Número de Proyecto-Tarea</b></td>
            <td></td>
            <td></td>
            <td style="text-align:center;vertical-align:center;"><b>Nombre del Proyecto</b></td>
        </tr>
        <tr>
            <td colspan="4" style="text-align:center;vertical-align:center;font-size:20px;border:1px solid black">
                <b>{{ $project_code }}</b>
            </td>
            <td colspan="2" style="text-align:center;vertical-align:center;font-size:20px;border:1px solid black">
                <b>{{ $nom_proyecto }}</b>
            </td>
            <td colspan="3"></td>

            <td></td>
            <td style="font-size:12px">
                <b>Fecha Comparativo</b>
            </td>
            <td></td>
            <td colspan="2" style="border:1px solid black"></td>
            <td style="font-size:12px">
                <b>Fecha Inicio</b>
            </td>
            <td></td>
            <td colspan="2" style="font-size:11px;border:1px solid black;text-align:center;vertical-align:center">
                27/11/2019
            </td>
        </tr>
        {{-- Aprofito que aquesta línia esta buida per posar els width de casa columna --}}
        <tr>
            <td style="width:2.14px"></td>
            <td style="width:14.29px"></td>
            <td style="width:10.72px"></td>
            <td style="width:7.86px"></td>
            <td style="width:73.71px"></td>
            <td style="width:27.71px"></td>
            <td style="width:9.43px"></td>
            <td style="width:12.43px"></td>
            <td style="width:9.43px"></td>
            <td style="width:11.86px"></td>
            <td style="width:10.86px"></td>
            <td style="width:11.57px"></td>
            <td style="width:11px"></td>
            <td style="width:15px"></td>
            <td style="width:17.14px"></td>
            <td style="width:11px"></td>
            <td style="width:15px"></td>
            <td style="width:14.71px"></td>
            <td style="width:15.86px"></td>
            <td style="width:15px"></td>
            <td style="width:14.86px"></td>
            <td style="width:14.86px"></td>
            <td style="width:15px"></td>
            <td style="width:14.86px"></td>
            <td style="width:10.86px"></td>
            <td style="width:15px"></td>
            <td style="width:14.86px"></td>
            <td style="width:13.43px"></td>
            <td style="width:15px"></td>
            <td style="width:12px"></td>
        </tr>
        <tr>
            <td colspan="5"></td>
            <td style="text-align:center;vertical-align:center;font-size:12px"><b>% MB PARA BUDGET AÑO</b></td>
            <td colspan="3"></td>

            <td colspan="5"></td>
            <td><b>Fecha Finalitzacion</b></td>
            <td></td>
            <td colspan="2" style="font-size:11px;border:1px solid black;text-align:center;vertical-align:center">

            </td>
        </tr>
        <tr>
            <td colspan="4" style="text-align:center;vertical-align:center;font-size:14px;border:1px solid black">
                <b>DIVISIÓN</b>
            </td>
            <td style="text-align:center;vertical-align:center;font-size:22px;border:1px solid black">
                <b>{{ $division->division_name }}</b>
            </td>
            <td style="text-align:center;vertical-align:center;font-size:22px;border:1px solid black">
                <b>{{ number_format($division->mb, 2, ',', '.') ?? 0 }}
                    %</b>
            </td>
        </tr>
        <tr>
            <td colspan="9"></td>

            <td colspan="2"></td>
            <td colspan="3" style="font-size:12px"><b>FORMA DE PAGO</b></td>
            <td colspan="2"></td>
            <td colspan="2" style="font-size:11px;border:1px solid black;text-align:center;vertical-align:center">
            </td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="text-align:right;vertical-align:center;font-size:10px;color:red;"><b>PROVEEDOR
                    ELEGIDO</b>
            </td>
            <td colspan="2" style="text-align:right;vertical-align:center;font-size:10px;color:red;"><b>IMPORTE
                    COMPRA</b></td>
            <td style="text-align:right;vertical-align:center;font-size:10px;color:red;"><b>% MB</b></td>
            <td colspan="3"></td>

        </tr>
        <tr>
            <td colspan="4" rowspan="2"
                style="text-align:center;vertical-align:center;font-size:17px;background-color:#fffc04;border:1px solid black">
                <b>{{ $suppliers_data[$supplier_approved_id]['name'] }}</b>

            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:22px;background-color:#fffc04;border:1px solid black">
                <b>{{ number_format($suppliers_data[$supplier_approved_id]['suma_importe_oferta'][0], 2, ',', '.') ?? 0 }}
                    €</b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:22px;background-color:#fffc04;border:1px solid black">
                <b>{{ number_format($percentage_mb, 2, ',', '.') ?? 0 }}
                    %</b>
            </td>
            <td colspan="3"></td>

            <td></td>
            <td colspan="8" rowspan="8" style="vertical-align:top;border:1px solid black;font-size:18px">
                <b>NOTA:</b>
            </td>
        </tr>
        <tr>
            <td colspan="3"></td>

        </tr>
        <tr>
            <td colspan="5"></td>
            <td style="text-align:right;vertical-align:center;font-size:10px;color:red;"><b>€ MB OPERACIÓN COMPRA</b>
            </td>
            <td colspan="3"></td>

        </tr>
        <tr>
            <td colspan="4" rowspan="2"
                style="text-align:center;vertical-align:center;font-size:14px;border:1px solid black"><b>COSTE MÁXIMO
                    DE COMPRA</b></td>
            <td rowspan="2" style="text-align:center;vertical-align:center;font-size:22px;border:1px solid black">
                <b>{{ number_format($maximal_purchase, 2, ',', '.') ?? 0 }}€</b>
            </td>
            <td rowspan="2" style="text-align:center;vertical-align:center;font-size:22px;border:1px solid black">
                <b>{{ number_format($venta_pec - $suppliers_data[$supplier_approved_id]['suma_importe_oferta'][0], 2, ',', '.') ?? 0 }}
                    €</b>
            </td>
            <td colspan="3"></td>

        </tr>
        <tr>
            <td colspan="3"></td>

        </tr>
        <tr>
            <td colspan="9"></td>

        </tr>
        <tr>
            <td colspan="9"></td>

        </tr>
        <tr>
            <td colspan="9"></td>

        </tr>
        <tr></tr>
        <tr>
            <td colspan="2" style="text-align:center;vertical-align:center;font-size:12px;border:1px solid black">
                <b>Asunto</b>
            </td>
            <td colspan="10" style="text-align:center;vertical-align:center;font-size:22px;border:1px solid black">
                <b>{{ $typology->name }}</b>
            </td>
        </tr>
        <tr>
            <td colspan="11" style="text-align:center;vertical-align:center;font-size:12px;border:1px solid black">
                <b></b>
            </td>
            <td colspan="1"
                style="text-align:center;vertical-align:center;font-size:12px;border:1px solid black;background-color:#fffc04">
                <b>% K obj = {{ $kobj }}</b>
            </td>
        </tr>
        <tr>
            <td rowspan="2" colspan="4"
                style="text-align:center;vertical-align:center;font-size:12px;border:1px solid black;">
                <b>PROVEEDOR</b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;color:red;border:1px solid black">
                <b>Importe
                    Oferta</b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;background-color:#f4dcdb;border:1px solid black">
                <b>€
                    Dif.
                    S/ Coste
                    Estudio</b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;background-color:#f4dcdb;border:1px solid black">
                <b>%
                    Dif. Respecto
                    Estudio</b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;background-color:#e0e4bc;border:1px solid black">
                <b>€ Dif. con Coste Máximo de Compra</b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;background-color:#e0e4bc;border:1px solid black">
                <b>%Dif. Respecto Coste Máximo de Compra</b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;background-color:#c0cce4;border:1px solid black">
                <b><i>€ Dif. S/ Venta</i></b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;background-color:#c0cce4;border:1px solid black">
                <b><i>% Dif. S/ Venta</i></b>
            </td>
            <td rowspan="2"
                style="text-align:center;vertical-align:center;font-size:12px;background-color:#fffc04;border:1px solid black">
                <b>Kreal coste real/venta</b>
            </td>
        </tr>
        <tr></tr>
        @foreach ($suppliers_data as $supplier_data)
            <tr>

                <td colspan="4" style="font-size:14px;border-left:1px solid black;">
                    <b>{{ $supplier_data['name'] }}</b>
                </td>
                <td style="text-align:right;vertical-align:center;font-size:12px;color:red;">
                    <b>{{ number_format($supplier_data['suma_importe_oferta'][0], 2, ',', '.') ?? 0 }}</b>
                </td>
                <td style="text-align:right;vertical-align:center;font-size:12px;">
                    <b>{{ number_format($supplier_data['dif_coste_estudio'][0], 2, ',', '.') ?? 0 }}</b>
                </td>
                <td style="text-align:right;vertical-align:center;font-size:12px;">
                    <b>{{ number_format($supplier_data['dif_porc_respect_estudio'][0], 2, ',', '.') ?? 0 }}%</b>
                </td>
                <td style="text-align:right;vertical-align:center;font-size:12px;">
                    <b>{{ number_format($supplier_data['dif_coste_max_compra'][0], 2, ',', '.') ?? 0 }}</b>
                </td>
                <td style="text-align:right;vertical-align:center;font-size:12px;">
                    <b>{{ number_format($supplier_data['dif_porc_coste_max_compra'][0], 2, ',', '.') }}% </b>
                </td>
                <td style="text-align:right;vertical-align:center;font-size:12px;">
                    <b>{{ number_format($supplier_data['dif_s_venta'][0], 2, ',', '.') ?? 0 }}</b>
                </td>
                <td style="text-align:right;vertical-align:center;font-size:12px;">
                    <b>{{ number_format($supplier_data['dif_per_s_venta'][0], 2, ',', '.') ?? 0 }}%</b>
                </td>
                <td style="text-align:center;vertical-align:center;font-size:12px;border-right:1px solid black">
                    <b>{{ number_format($supplier_data['k_real'][0], 2, ',', '.') ?? 0 }}</b>
                </td>
            </tr>
        @endforeach
        <tr>
            <td colspan="4" style="font-size:14px;border-left:1px solid black;"><b>COSTE MÁXIMO DE COMPRA</b></td>
            <td></td>
            <td style="text-align:right;vertical-align:center;font-size:12px;color:blue">
                <b>{{ number_format($maximal_purchase, 2, ',', '.') ?? 0 }}</b>
            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;color:red;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:center;vertical-align:center;font-size:12px;border-right:1px solid black">

            </td>
        </tr>
        <tr>
            <td colspan="4" style="font-size:14px;border-left:1px solid black;"><b>OFERTA OPTIMA</b></td>
            <td></td>
            <td style="text-align:right;vertical-align:center;font-size:12px;color:blue">
                <b>{{ number_format($optimal_ofert, 2, ',', '.') ?? 0 }}</b>
            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;color:red;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:center;vertical-align:center;font-size:12px;border-right:1px solid black">

            </td>
        </tr>
        <tr>
            <td colspan="4" style="font-size:14px;border-left:1px solid black;"><b>DIFERENCIAL MAXIMO POSIBLE</b>
            </td>
            <td></td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">
                <b>{{ number_format($maximal_diferential, 2, ',', '.') ?? 0 }}</b>
            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;color:red;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;">

            </td>
            <td style="text-align:center;vertical-align:center;font-size:12px;border-right:1px solid black">

            </td>
        </tr>
        <tr>
            <td colspan="4" style="font-size:14px;border-left:1px solid black;border-bottom:1px solid black"></td>
            <td style="font-size:14px;border-bottom:1px solid black"></td>
            <td style="text-align:right;vertical-align:center;font-size:12px;border-bottom:1px solid black">

            </td>
            <td style=" text-align:right;vertical-align:center;font-size:12px;border-bottom:1px solid black">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;border-bottom:1px solid black">

            </td>
            <td style=" text-align:right;vertical-align:center;font-size:12px;border-bottom:1px solid black">

            </td>
            <td style="text-align:right;vertical-align:center;font-size:12px;border-bottom:1px solid black">

            </td>
            <td style=" text-align:right;vertical-align:center;font-size:12px;border-bottom:1px solid black">

            </td>
            <td
                style="text-align:center;vertical-align:center;font-size:12px;border-right:1px solid black;border-bottom:1px solid black">

            </td>
        </tr>

    </tbody>
</table>
