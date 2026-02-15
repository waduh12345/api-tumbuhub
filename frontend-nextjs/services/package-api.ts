import { apiSlice } from "../base-query";
import type {
  Package,
  PackageListResponse,
  PackageStorePayload,
} from "@/types/package";

interface GetPackagesParams {
  page: number;
  paginate: number;
  search?: string;
  orderBy?: string;
  order?: string;
}

const transformListResponse = (response: {
  code: number;
  message: string;
  data: {
    current_page: number;
    data: Package[];
    last_page: number;
    total: number;
    per_page: number;
  };
}): PackageListResponse => ({
  data: response.data.data,
  last_page: response.data.last_page,
  current_page: response.data.current_page,
  total: response.data.total,
  per_page: response.data.per_page,
});

export const packageApi = apiSlice.injectEndpoints({
  endpoints: (builder) => ({
    getPackages: builder.query<PackageListResponse, GetPackagesParams>({
      query: ({ page, paginate, search = "", orderBy, order }) => {
        const params: Record<string, string | number | undefined> = {
          page,
          paginate,
          search,
        };
        if (orderBy != null) params.orderBy = orderBy;
        if (order != null) params.order = order;
        return { url: "/package/packages", method: "GET", params };
      },
      transformResponse: transformListResponse,
      providesTags: (result) =>
        result
          ? [
              ...result.data.map(({ id }) => ({
                type: "Package" as const,
                id,
              })),
              { type: "Package", id: "LIST" },
            ]
          : [{ type: "Package", id: "LIST" }],
    }),

    getPackageById: builder.query<Package, number>({
      query: (id) => ({ url: `/package/packages/${id}`, method: "GET" }),
      transformResponse: (response: {
        code: number;
        message: string;
        data: Package;
      }) => response.data,
      providesTags: (result, _error, id) => [{ type: "Package", id }],
    }),

    createPackage: builder.mutation<Package, PackageStorePayload>({
      query: (body) => ({
        url: "/package/packages",
        method: "POST",
        body,
      }),
      transformResponse: (response: {
        code: number;
        message: string;
        data: Package;
      }) => response.data,
      invalidatesTags: [{ type: "Package", id: "LIST" }],
    }),

    updatePackage: builder.mutation<
      Package,
      { id: number; payload: Partial<PackageStorePayload> }
    >({
      query: ({ id, payload }) => ({
        url: `/package/packages/${id}`,
        method: "PUT",
        body: payload,
      }),
      transformResponse: (response: {
        code: number;
        message: string;
        data: Package;
      }) => response.data,
      invalidatesTags: (result, _error, { id }) => [
        { type: "Package", id },
        { type: "Package", id: "LIST" },
      ],
    }),

    deletePackage: builder.mutation<
      { code: number; message: string },
      number
    >({
      query: (id) => ({
        url: `/package/packages/${id}`,
        method: "DELETE",
      }),
      transformResponse: (response: {
        code: number;
        message: string;
        data: unknown;
      }) => ({ code: response.code, message: response.message }),
      invalidatesTags: (_result, _error, id) => [
        { type: "Package", id },
        { type: "Package", id: "LIST" },
      ],
    }),
  }),
  overrideExisting: false,
});

export const {
  useGetPackagesQuery,
  useGetPackageByIdQuery,
  useCreatePackageMutation,
  useUpdatePackageMutation,
  useDeletePackageMutation,
} = packageApi;
