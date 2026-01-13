<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=1024">
  <title><?= $PageTitle ?></title>
  <link rel="icon" href="<?= base_url('assets/images/' . $appData['appLogo']) ?>">
  <style>
    body {
      margin: 0;
      padding: 5px;
    }

    table {
      width: 520px;
      height: 325px;
      margin-bottom: 20px;
      padding: 0;
      border: 1px solid #c1c1c1;
    }

    .header {
      background: #eee;
      color: #333;
      padding: 15px 10px 15px 25px;
      font-size: 1em;
      font-weight: 500;
      border-bottom: 1px solid #ccc;
    }

    .content {
      background: #fafafa;
      color: #333;
      margin: 0;
      padding: 8px;
      font-size: 0.85em;
      text-align: left;
      text-transform: uppercase;
    }

    .content-value {
      background: #f3f3f3;
      color: #333;
      margin: 0;
      padding: 8px;
      font-size: 0.9em;
      text-align: left;
    }

    .footer {
      background: #eee;
      color: #333;
      margin: 0;
      padding: 15px 5px 10px 5px;
      border-top: 2px solid #ccc;
    }

    .mb-0 {
      margin-bottom: 0;
    }

    .mb-05 {
      margin-bottom: 0.5em;
    }

    .mb-1 {
      margin-bottom: 1em;
    }

    @media print {
      @page {
        size: auto;
        margin: 0;
      }

      html,
      body {
        width: auto;
        height: auto;
        font-size: 14px;
        background: #fff;
        overflow: visible;
      }

      table {
        page-break-inside: avoid;
      }

      tr {
        page-break-inside: avoid;
        page-break-after: auto;
      }

      .button-hide {
        display: none;
      }
    }
  </style>
</head>

<body>
  <button class="button-hide" style="margin-bottom: 1em" onclick="window.print()">Cetak Dokumen</button>
  <?php foreach ($UserData->result() as $User) : ?>
    <table>
      <tr>
        <td class="header" colspan="2">
          <div>
            <img align="left" width="70" height="70" src="<?= base_url('assets/images/' . $appData['schLogo']) ?>" style="margin-right: 1.5em">
            <span style="font-size: 1.25em"><?= $appData['schName'] ?></span>
            <hr style="border-bottom: 1px solid #333">
            <span style="font-size: 0.9em">
              <?= $appData['schAddress'] ?>
              <br />
              Telepon: <?= $appData['schPhone'] ?> Email: <?= $appData['schEmail'] ?>
            </span>
          </div>
        </td>
      </tr>
      <tr>
        <td width="35%" class="content">Nama Lengkap</td>
        <td class="content-value"><?= view($User->nama_lengkap) ?></td>
      </tr>
      <?php if ($studentData->num_rows() == 1) : ?>
        <?php foreach ($studentData->result() as $Student) : ?>
          <tr>
            <td width="35%" class="content">Nama Kelas</td>
            <td class="content-value"><?= view($Student->nama_kelas . ' ' . $Student->jurusan) ?></td>
          </tr>
          <tr>
            <td width="35%" class="content">Tahun Ajaran</td>
            <td class="content-value"><?= view($Student->tahun_ajaran) ?></td>
          </tr>
        <?php endforeach ?>
      <?php endif ?>
      <tr>
        <td width="35%" class="content">Username</td>
        <td class="content-value"><?= view($User->username) ?></td>
      </tr>
      <tr>
        <td width="35%" class="content">Password</td>
        <td class="content-value">Tanggal Lahir Anda</td>
      </tr>
      <tr>
        <td class="footer" colspan="2"></td>
      </tr>
    </table>
  <?php endforeach ?>
</body>

</html>