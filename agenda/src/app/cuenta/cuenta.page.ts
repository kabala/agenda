import { Component } from '@angular/core';
import { ModalController } from '@ionic/angular';
import { AccesoServicio } from '../servicios/acceso';

@Component({
  selector: 'app-cuenta',
  templateUrl: './cuenta.page.html',
  styleUrls: ['./cuenta.page.scss'],
  standalone: false,
})
export class CuentaPage {
  txtcedula: string = '';
  txtnombre: string = '';
  txtapellido: string = '';
  txtcorreo: string = '';
  txtclave: string = '';
  txtcclave: string = '';
  cedulaExiste: boolean = false;

  constructor(
    public servicio: AccesoServicio,
    public modalCtrl: ModalController
  ) {}

  vcedula() {
    const cedula = this.txtcedula.trim();
    if (!cedula) {
      this.cedulaExiste = false;
      return;
    }

    const datos = {
      accion: 'vcedula',
      cedula,
    };

    this.servicio.postData(datos, false).subscribe((res: any) => {
      this.cedulaExiste = !!res.estado;
      if (this.cedulaExiste) {
        this.servicio.mostrarMensaje(res.mensaje);
      }
    });
  }

  guardar() {
    const cedula = this.txtcedula.trim();
    const nombre = this.txtnombre.trim();
    const apellido = this.txtapellido.trim();
    const correo = this.txtcorreo.trim();

    if (!cedula || !nombre || !apellido || !correo || !this.txtclave || !this.txtcclave) {
      this.servicio.mostrarMensaje('Complete todos los campos');
      return;
    }

    if (this.cedulaExiste) {
      this.servicio.mostrarMensaje('La cedula ya esta registrada');
      return;
    }

    if (this.txtclave !== this.txtcclave) {
      this.servicio.mostrarMensaje('Las claves no coinciden');
      return;
    }

    const datos = {
      accion: 'crear',
      cedula,
      nombre,
      apellido,
      correo,
      clave: this.txtclave,
    };

    this.servicio.postData(datos).subscribe((res: any) => {
      if (res.estado) {
        this.servicio.mostrarMensaje(res.mensaje);
        this.modalCtrl.dismiss({ cedula }, 'creado');
      } else {
        this.servicio.mostrarMensaje(res.mensaje);
      }
    });
  }

  cerrar() {
    this.modalCtrl.dismiss(null, 'cancel');
  }
}
