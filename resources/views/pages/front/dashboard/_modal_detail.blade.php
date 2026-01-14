<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabeledt">Detail Rig</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>


        </div>
        <div class="modal-body">
            <table class="table w-100">
                <tr>
                    <td>Nama Rig</td>
                    <td>:</td>
                    <td>{{ $rig->rig_name }}</td>
                </tr>
                <tr>
                    <td>Field</td>
                    <td>:</td>
                    <td>{{ $rig->field->name }}</td>
                </tr>
                <tr>
                    <td>HP</td>
                    <td>:</td>
                    <td>{{ $rig->hp }}</td>
                </tr>
                <tr>
                    <td>PLO</td>
                    <td>:</td>
                    <td>{{ dateIndo($rig->plo) }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>:</td>
                    <td>
                        @if ($status == 'operation')
                            <span class="badge bg-warning">Sedang Beroperasi</span>
                        @elseif($status == 'available')
                            <span class="badge bg-success">Tersedia</span>
                        @endif
                    </td>
                </tr>
                @if ($status == 'operation')
                    <tr>
                        <td>Beroperasi di</td>
                        <td>:</td>
                        <td>{{ $sumur_operasi }}</td>
                    </tr>
                    <tr>
                        <td>Tersedia dalam</td>
                        <td>:</td>
                        <td>{{ $sisa_hari }} hari</td>
                    </tr>
                @endif
                <tr>
                    <td>Jarak Rig Ke Tempat Saya</td>
                    <td>:</td>
                    <td>{{ $distance }}</td>
                </tr>
                <tr>
                    <td>Durasi Perjalanan</td>
                    <td>:</td>
                    <td>{{ $duration }}</td>
                </tr>

                <tr>
                    <td colspan="3">
                        <a class="fw-bold btn btn-primary"
                            href="https://www.google.com/maps/search/?api=1&query={{ $rig_pos->latitude }},{{ $rig_pos->longitude }}"
                            target="_blank">Lihat di Google Maps</a>
                    </td>
                </tr>

            </table>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <span class="d-none d-sm-block">Tutup</span></button>
        </div>
    </div>
</div>
