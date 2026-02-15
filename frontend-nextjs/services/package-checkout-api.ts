import { apiSlice } from "../base-query";
import type {
  PackageCheckoutPayload,
  PackageCheckoutResponse,
} from "@/types/package/checkout";

/**
 * Checkout API: payload gabungan (form daftar + package + payment) dikirim ke Laravel.
 * Laravel: POST /package/checkout
 * Body: PackageCheckoutPayload
 * Response: { code, message, data } dengan data berisi email, password? (user baru), token, registration_id, payment_id
 */
export const packageCheckoutApi = apiSlice.injectEndpoints({
  endpoints: (builder) => ({
    submitCheckout: builder.mutation<
      PackageCheckoutResponse,
      PackageCheckoutPayload
    >({
      query: (body) => ({
        url: "/package/checkout",
        method: "POST",
        body,
      }),
      transformResponse: (response: PackageCheckoutResponse) => response,
    }),
  }),
  overrideExisting: false,
});

export const { useSubmitCheckoutMutation } = packageCheckoutApi;
