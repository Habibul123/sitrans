					<?php if ($this->session->flashdata('msgSuccess')) : ?>
						<div class="alert alert-success" id="pesan_notifikasi" role="alert" style="font-size: 1em">
							<div class="media">
								<div class="media-left">
									<i class="fa fa-check-circle fa-2x"></i>
								</div>
								<div class="media-body">
									<p>
										<strong><?= $this->session->flashdata('msgSuccess') ?></strong>
										<br />
										<?= $this->session->flashdata('msgSuccess_c') ?>
									</p>
								</div>
							</div>
						</div>
					<?php endif ?>
					<?php if ($this->session->flashdata('msgError')) : ?>
						<div class="alert alert-danger" id="pesan_notifikasi" role="alert" style="font-size: 1em">
							<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							<div class="media">
								<div class="media-left">
									<i class="fa fa-times-circle fa-2x"></i>
								</div>
								<div class="media-body">
									<p>
										<strong><?= $this->session->flashdata('msgError') ?></strong>
										<br />
										<?= $this->session->flashdata('msgError_c') ?>
									</p>
								</div>
							</div>
						</div>
					<?php endif ?>