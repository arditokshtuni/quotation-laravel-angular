import {
  ChangeDetectionStrategy,
  Component,
  OnInit,
  inject,
  signal,
} from '@angular/core';
import { CommonModule } from '@angular/common';
import {
  AbstractControl,
  FormBuilder,
  ReactiveFormsModule,
  ValidationErrors,
  ValidatorFn,
  Validators,
} from '@angular/forms';
import { Router } from '@angular/router';
import { HttpErrorResponse } from '@angular/common/http';
import { finalize } from 'rxjs';

import { AuthService } from '../../core/services/auth.service';
import { CurrencyService } from '../../core/services/currency.service';
import { QuotationService } from '../../core/services/quotation.service';
import { Currency } from '../../core/models/currency.models';
import { QuotationResponse } from '../../core/models/quotation.models';

const dateRangeValidator: ValidatorFn = (
  ctrl: AbstractControl,
): ValidationErrors | null => {
  const start = ctrl.get('start_date')?.value as string | null;
  const end = ctrl.get('end_date')?.value as string | null;
  if (!start || !end) return null;
  return end >= start ? null : { dateRange: true };
};

const AGE_PATTERN = /^\s*\d+(\s*,\s*\d+)*\s*$/;

const ageListValidator: ValidatorFn = (
  ctrl: AbstractControl,
): ValidationErrors | null => {
  const value = (ctrl.value ?? '') as string;
  if (!value) return null;
  if (!AGE_PATTERN.test(value)) return { ageFormat: true };
  const ages = value.split(',').map((p) => Number(p.trim()));
  if (ages.some((a) => Number.isNaN(a) || a < 0 || a > 120)) {
    return { ageRange: true };
  }
  return null;
};

function normalizeAges(rawAges: string): string {
  return rawAges
    .split(',')
    .map((p) => p.trim())
    .filter((p) => p.length > 0)
    .join(',');
}

@Component({
  selector: 'app-quotation',
  standalone: true,
  imports: [CommonModule, ReactiveFormsModule],
  templateUrl: './quotation.html',
  changeDetection: ChangeDetectionStrategy.OnPush,
})
export class QuotationComponent implements OnInit {
  private readonly fb = inject(FormBuilder);
  private readonly auth = inject(AuthService);
  private readonly router = inject(Router);
  private readonly currencyService = inject(CurrencyService);
  private readonly quotationService = inject(QuotationService);

  readonly currencies = signal<Currency[]>([]);
  readonly currenciesLoading = signal(false);
  readonly currenciesError = signal<string | null>(null);

  readonly submitting = signal(false);
  readonly submitError = signal<string | null>(null);
  readonly result = signal<QuotationResponse | null>(null);

  readonly loggingOut = signal(false);

  readonly form = this.fb.nonNullable.group(
    {
      age: ['', [Validators.required, ageListValidator]],
      currency_id: this.fb.nonNullable.control<string | null>(null, [
        Validators.required,
      ]),
      start_date: ['', [Validators.required]],
      end_date: ['', [Validators.required]],
    },
    { validators: dateRangeValidator },
  );

  ngOnInit(): void {
    this.loadCurrencies();
  }

  loadCurrencies(): void {
    this.currenciesLoading.set(true);
    this.currenciesError.set(null);
    this.currencyService
      .getCurrencies()
      .pipe(finalize(() => this.currenciesLoading.set(false)))
      .subscribe({
        next: (list) => this.currencies.set(list),
        error: (err: HttpErrorResponse) =>
          this.currenciesError.set(
            err.status === 0
              ? 'Cannot reach the server.'
              : 'Failed to load currencies.',
          ),
      });
  }

  submit(): void {
    this.submitError.set(null);
    this.result.set(null);

    if (this.form.invalid) {
      this.form.markAllAsTouched();
      return;
    }

    const raw = this.form.getRawValue();
    const payload = {
      age: normalizeAges(raw.age),
      currency_id: raw.currency_id as string,
      start_date: raw.start_date,
      end_date: raw.end_date,
    };

    this.submitting.set(true);
    this.quotationService
      .getQuotation(payload)
      .pipe(finalize(() => this.submitting.set(false)))
      .subscribe({
        next: (res) => this.result.set(res),
        error: (err: HttpErrorResponse) =>
          this.submitError.set(this.resolveError(err)),
      });
  }

  logout(): void {
    this.loggingOut.set(true);
    this.auth
      .logout()
      .pipe(finalize(() => this.loggingOut.set(false)))
      .subscribe({
        next: () => this.router.navigate(['/login']),
        error: () => {
          this.auth.clearToken();
          this.router.navigate(['/login']);
        },
      });
  }

  prettyJson(value: unknown): string {
    try {
      return JSON.stringify(value, null, 2);
    } catch {
      return String(value);
    }
  }

  private resolveError(err: HttpErrorResponse): string {
    if (err.status === 0) return 'Cannot reach the server.';
    if (err.status === 422) return (err.error?.message as string) ?? 'Validation failed.';
    const msg = (err.error?.message as string) ?? err.message;
    return msg || 'Failed to fetch quotation.';
  }
}
