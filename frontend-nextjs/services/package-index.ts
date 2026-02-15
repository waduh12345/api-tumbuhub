/**
 * Re-export all Package API hooks.
 * Pastikan base-query (apiSlice) mendaftarkan tag types:
 * Package, PackageFeature, PackageRegistration, PackagePayment, PackageRegistrationLog
 */

export {
  useGetPackagesQuery,
  useGetPackageByIdQuery,
  useCreatePackageMutation,
  useUpdatePackageMutation,
  useDeletePackageMutation,
} from "./package-api";

export {
  useGetPackageFeaturesQuery,
  useGetPackageFeatureByIdQuery,
  useCreatePackageFeatureMutation,
  useUpdatePackageFeatureMutation,
  useDeletePackageFeatureMutation,
} from "./package-feature-api";

export {
  useGetPackageRegistrationsQuery,
  useGetPackageRegistrationByIdQuery,
  useGetPackageRegistrationUsageSummaryQuery,
  useCreatePackageRegistrationMutation,
  useUpdatePackageRegistrationMutation,
  useDeletePackageRegistrationMutation,
} from "./package-registration-api";

export {
  useGetPackagePaymentsQuery,
  useGetPackagePaymentByIdQuery,
  useCreatePackagePaymentMutation,
  useUpdatePackagePaymentMutation,
  useDeletePackagePaymentMutation,
  useApprovePackagePaymentMutation,
} from "./package-payment-api";

export {
  useGetPackageRegistrationLogsQuery,
  useGetPackageRegistrationLogByIdQuery,
  useCreatePackageRegistrationLogMutation,
  useUpdatePackageRegistrationLogMutation,
  useDeletePackageRegistrationLogMutation,
} from "./package-registration-log-api";

export { useSubmitCheckoutMutation } from "./package-checkout-api";
