import { TestBed } from '@angular/core/testing';
import { provideHttpClient } from '@angular/common/http';

import { AccesoServicio } from './acceso';

describe('AccesoServicio', () => {
  let service: AccesoServicio;

  beforeEach(() => {
    TestBed.configureTestingModule({
      providers: [provideHttpClient()],
    });
    service = TestBed.inject(AccesoServicio);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
